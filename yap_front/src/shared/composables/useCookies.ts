export const useCookies = () => {
  const setCookie = (name: string, value: string, days?: number) => {
    let expires = '';
    if (days) {
      const date = new Date();
      date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
      expires = '; expires=' + date.toUTCString();
    }
    document.cookie = name + '=' + (value || '') + expires + '; path=/';
  };

  const getCookie = (name: string): string | null => {
    const nameEQ = name + '=';
    const ca = document.cookie.split(';');
    for (let i = 0; i < ca.length; i++) {
      let c = ca[i];
      while (c.charAt(0) === ' ') c = c.substring(1, c.length);
      if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
    }
    return null;
  };

  const deleteCookie = (name: string) => {
    document.cookie = name + '=; Max-Age=-99999999; path=/';
  };

  const setUsersAgreement = (accepted: boolean) => {
    if (accepted) {
      setCookie('users_agreement', 'yes', 365);
    } else {
      deleteCookie('users_agreement');
    }
  };

  const getUsersAgreement = (): boolean => {
    return getCookie('users_agreement') === 'yes';
  };

  return {
    setCookie,
    getCookie,
    deleteCookie,
    setUsersAgreement,
    getUsersAgreement
  };
}; 