import { ref, computed } from 'vue';
import { createGuestSession } from '../api';
import type { IGuestSession, IClientInfo } from '../types';

const STORAGE_KEY = 'guest_session';

class GuestSessionManager {
  private session = ref<IGuestSession | null>(null);
  private isLoading = ref(false);
  private error = ref<string | null>(null);
  private refreshTimer: number | null = null;
  private retryCount = 0;
  private maxRetries = 3;
  private retryTimeout: number | null = null;
  private initialized = false;
  private createSessionPromise: Promise<IGuestSession | null> | null = null;
  private autoRefreshInterval: number | null = null;

  constructor() {
    this.loadFromStorage();
    this.setupAutoRefresh();
    this.initialized = true;
  }

  private loadFromStorage() {
    try {
      const stored = localStorage.getItem(STORAGE_KEY);
      if (stored) {
        const session = JSON.parse(stored) as IGuestSession;
        
        if (this.isSessionValid(session)) {
          this.session.value = session;
          this.retryCount = 0;
        } else {
          this.removeFromStorage();
        }
      }
    } catch (error) {
      this.removeFromStorage();
    }
  }

  private saveToStorage(session: IGuestSession) {
    try {
      localStorage.setItem(STORAGE_KEY, JSON.stringify(session));
    } catch (error) {
      console.error('Error saving session to storage:', error);
    }
  }

  private removeFromStorage() {
    try {
      localStorage.removeItem(STORAGE_KEY);
    } catch (error) { 
        console.error('Error removing session from storage:', error);
    }
  }

  private isSessionValid(session: IGuestSession): boolean {
    const now = Math.floor(Date.now() / 1000);
    const bufferTime = 300;
    return session.expires > (now + bufferTime);
  }

  private setupAutoRefresh() {
    if (this.autoRefreshInterval) {
      clearInterval(this.autoRefreshInterval);
    }
    
    this.autoRefreshInterval = setInterval(() => {
      if (this.initialized && 
          this.session.value && 
          !this.isSessionValid(this.session.value) && 
          !this.isLoading.value && 
          !this.createSessionPromise) {
        this.createSession();
      }
    }, 30 * 60 * 1000);
  }

  private scheduleRefresh(expiresAt: number) {
    if (this.refreshTimer) {
      clearTimeout(this.refreshTimer);
    }

    const now = Math.floor(Date.now() / 1000);
    const refreshTime = (expiresAt - now - 300) * 1000;

    if (refreshTime > 0) {
      this.refreshTimer = setTimeout(() => {
        if (!this.isLoading.value && !this.createSessionPromise) {
          this.createSession();
        }
      }, refreshTime);
    }
  }

  private getRetryDelay(): number {
    return Math.min(5000 * Math.pow(3, this.retryCount), 60000);
  }

  async createSession(clientInfo?: IClientInfo): Promise<IGuestSession | null> {
    if (this.createSessionPromise) {
      return await this.createSessionPromise;
    }

    if (this.retryCount >= this.maxRetries) {
      this.error.value = `Max retry attempts (${this.maxRetries}) reached. Please check your connection.`;
      return null;
    }

    this.createSessionPromise = this._createSessionInternal(clientInfo);
    
    try {
      const result = await this.createSessionPromise;
      return result;
    } finally {
      this.createSessionPromise = null;
    }
  }

  private async _createSessionInternal(clientInfo?: IClientInfo): Promise<IGuestSession | null> {
    if (this.session.value && this.isSessionValid(this.session.value)) {
      return this.session.value;
    }

    this.isLoading.value = true;
    this.error.value = null;

    try {
      const response = await createGuestSession(clientInfo);

      if (response.success) {
        const newSession: IGuestSession = {
          session_token: response.session_token,
          session_id: response.session_id,
          expires: response.expires,
          user_id: response.user_id
        };

        this.session.value = newSession;
        this.saveToStorage(newSession);
        this.scheduleRefresh(newSession.expires);
        this.retryCount = 0;

        return newSession;
      } else {
        throw new Error('Failed to create guest session');
      }
    } catch (error) {
      this.retryCount++;
      const errorMessage = error instanceof Error ? error.message : 'Unknown error';
      
      if (errorMessage.includes('Network Error') || errorMessage.includes('CORS')) {
        this.error.value = 'CORS Error: Restart dev server required';
        this.retryCount = this.maxRetries;
      } else {
        this.error.value = errorMessage;
        
        if (this.retryCount < this.maxRetries) {
          const delay = this.getRetryDelay();
          
          if (this.retryTimeout) {
            clearTimeout(this.retryTimeout);
          }
          
          this.retryTimeout = setTimeout(() => {
            this.createSession(clientInfo);
          }, delay);
        }
      }
      
      return null;
    } finally {
      this.isLoading.value = false;
    }
  }

  async ensureValidSession(): Promise<IGuestSession | null> {
    if (this.session.value && this.isSessionValid(this.session.value)) {
      return this.session.value;
    }

    if (this.retryCount >= this.maxRetries) {
      return null;
    }

    if (this.createSessionPromise) {
      return await this.createSessionPromise;
    }

    return await this.createSession();
  }

  getSessionToken(): string | null {
    const token = this.session.value?.session_token || null;
    if (token && this.isSessionValid(this.session.value!)) {
      return token;
    } else if (token) {
      return null;
    } else {
      return null;
    }
  }

  getSessionId(): number | null {
    return this.session.value?.session_id || null;
  }

  clearSession() {
    this.session.value = null;
    this.removeFromStorage();
    this.retryCount = 0;
    
    if (this.refreshTimer) {
      clearTimeout(this.refreshTimer);
      this.refreshTimer = null;
    }
    
    if (this.retryTimeout) {
      clearTimeout(this.retryTimeout);
      this.retryTimeout = null;
    }

    if (this.autoRefreshInterval) {
      clearInterval(this.autoRefreshInterval);
      this.autoRefreshInterval = null;
    }

    this.createSessionPromise = null;
  }

  resetAndRetry() {
    this.retryCount = 0;
    this.error.value = null;
    
    if (this.retryTimeout) {
      clearTimeout(this.retryTimeout);
      this.retryTimeout = null;
    }

    this.createSessionPromise = null;
    
    return this.createSession();
  }

  get currentSession() {
    return computed(() => this.session.value);
  }

  get isSessionLoading() {
    return computed(() => this.isLoading.value);
  }

  get sessionError() {
    return computed(() => this.error.value);
  }

  get hasValidSession() {
    return computed(() => {
      return this.session.value ? this.isSessionValid(this.session.value) : false;
    });
  }

  get canRetry() {
    return computed(() => this.retryCount < this.maxRetries);
  }
}

const sessionManager = new GuestSessionManager();

export function useGuestSession() {
  return {
    currentSession: sessionManager.currentSession,
    isLoading: sessionManager.isSessionLoading,
    error: sessionManager.sessionError,
    hasValidSession: sessionManager.hasValidSession,
    canRetry: sessionManager.canRetry,
    
    createSession: sessionManager.createSession.bind(sessionManager),
    ensureValidSession: sessionManager.ensureValidSession.bind(sessionManager),
    getSessionToken: sessionManager.getSessionToken.bind(sessionManager),
    getSessionId: sessionManager.getSessionId.bind(sessionManager),
    clearSession: sessionManager.clearSession.bind(sessionManager),
    resetAndRetry: sessionManager.resetAndRetry.bind(sessionManager)
  };
} 