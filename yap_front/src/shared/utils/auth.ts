export const isUserAuthenticated = (): boolean => {
  try {
    const cookies = document.cookie.split(';');
    const accessTokenCookie = cookies.find(cookie => cookie.trim().startsWith('accessToken='));
    if (accessTokenCookie) {
      const tokenValue = accessTokenCookie.split('=')[1];
      if (tokenValue && tokenValue !== 'false') {
        return true;
      }
    }
  } catch (error) {
    console.warn('Ошибка при проверке cookie:', error);
  }

  const AUTH_TOKEN_KEY = 'auth_token';
  const AUTH_EXPIRES_KEY = 'auth_expires';
  const AUTH_STATUS_KEY = 'auth_status';
  
  const token = localStorage.getItem(AUTH_TOKEN_KEY);
  const expires = localStorage.getItem(AUTH_EXPIRES_KEY);
  const authStatus = localStorage.getItem(AUTH_STATUS_KEY);
  
  if (!token || !expires || authStatus !== 'authorized') {
    return false;
  }
  
  const expirationTime = parseInt(expires, 10);
  const currentTime = Math.floor(Date.now() / 1000);
  
  return currentTime < expirationTime;
};

export const getSessionToken = (): string | null => {
  try {
    const cookies = document.cookie.split(';');
    const accessTokenCookie = cookies.find(cookie => cookie.trim().startsWith('accessToken='));
    if (accessTokenCookie) {
      const tokenValue = accessTokenCookie.split('=')[1];
      if (tokenValue && tokenValue !== 'false') {
        return tokenValue;
      }
    }
  } catch (error) {
    console.warn('Ошибка при получении токена из cookie:', error);
  }

  if (isUserAuthenticated()) {
    return localStorage.getItem('auth_token');
  }
  
  return null;
}; 