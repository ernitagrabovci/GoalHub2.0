import { createContext, useContext, useState, useCallback, useEffect, type ReactNode } from 'react';
import { useNavigate } from 'react-router-dom';
import api from '@/lib/api';

interface User {
  id: number;
  name: string;
  email: string;
  role?: string;
  avatar?: string;
}

interface AuthContextType {
  user: User | null;
  token: string | null;
  isAuthenticated: boolean;
  isLoading: boolean;
  loginWithGoogle: (credential: string) => Promise<void>;
  signupWithGoogle: (credential: string) => Promise<{ shouldLogin?: boolean }>;
  loginWithEmail: (email: string, password: string) => Promise<void>;
  signupWithEmail: (name: string, email: string, password: string, role?: string) => Promise<{ shouldLogin?: boolean }>;
  logout: () => void;
}

const AuthContext = createContext<AuthContextType | null>(null);

export function AuthProvider({ children }: { children: ReactNode }) {
  const [user, setUser] = useState<User | null>(() => {
    try {
      const stored = localStorage.getItem('auth_user');
      if (!stored || stored === "undefined" || stored === "null") return null;
      return JSON.parse(stored);
    } catch {
      localStorage.removeItem('auth_user');
      return null;
    }
  });
  const [token, setToken] = useState<string | null>(() => localStorage.getItem('auth_token'));
  const [isLoading, setIsLoading] = useState(false);

  const saveAuth = (data: { token: string; user: User }) => {
    localStorage.setItem('auth_token', data.token);
    localStorage.setItem('auth_user', JSON.stringify(data.user));
    setToken(data.token);
    setUser(data.user);
  };

  const loginWithGoogle = useCallback(async (credential: string) => {
    setIsLoading(true);
    try {
      const { data } = await api.post('/auth/google/login', { credential });
      saveAuth(data);
    } finally {
      setIsLoading(false);
    }
  }, []);

  const signupWithGoogle = useCallback(async (credential: string) => {
    setIsLoading(true);
    try {
      try {
        const { data } = await api.post('/auth/google/signup', { credential });
        saveAuth(data);
        return {};
      } catch (err: any) {
        if (err.response?.status === 409) {
          return { shouldLogin: true };
        }
        throw err;
      }
    } finally {
      setIsLoading(false);
    }
  }, []);

  const loginWithEmail = useCallback(async (email: string, password: string) => {
    setIsLoading(true);
    try {
      const { data } = await api.post('/auth/login', { email, password });
      saveAuth(data);
    } finally {
      setIsLoading(false);
    }
  }, []);

  const signupWithEmail = useCallback(async (name: string, email: string, password: string, role?: string) => {
    setIsLoading(true);
    try {
      try {
        const { data } = await api.post('/auth/signup', { name, email, password, role });
        saveAuth(data);
        return {};
      } catch (err: any) {
        if (err.response?.status === 409) {
          return { shouldLogin: true };
        }
        throw err;
      }
    } finally {
      setIsLoading(false);
    }
  }, []);

  const logout = useCallback(() => {
    localStorage.removeItem('auth_token');
    localStorage.removeItem('auth_user');
    setToken(null);
    setUser(null);
  }, []);

  return (
    <AuthContext.Provider value={{ user, token, isAuthenticated: !!token && !!user, isLoading, loginWithGoogle, signupWithGoogle, loginWithEmail, signupWithEmail, logout }}>
      {children}
    </AuthContext.Provider>
  );
}

export function useAuth() {
  const ctx = useContext(AuthContext);
  if (!ctx) throw new Error('useAuth must be used within AuthProvider');
  return ctx;
}
