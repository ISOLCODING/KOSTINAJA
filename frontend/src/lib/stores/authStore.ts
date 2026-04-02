import { create } from "zustand";
import { persist, createJSONStorage } from "zustand/middleware";
import { User, LoginPayload, RegisterPayload, AuthResponse } from "@/types/user";
import apiClient from "@/lib/api/client";

interface AuthState {
  user: User | null;
  token: string | null;
  isAuthenticated: boolean;
  isLoading: boolean;
  login: (payload: LoginPayload) => Promise<AuthResponse>;
  register: (payload: RegisterPayload) => Promise<AuthResponse>;
  logout: () => void;
  setUser: (user: User) => void;
  checkAuth: () => void;
}

export const useAuthStore = create<AuthState>()(
  persist(
    (set) => ({
      user: null,
      token: null,
      isAuthenticated: false,
      isLoading: false,

      login: async (payload) => {
        set({ isLoading: true });
        try {
          const response = await apiClient.post<AuthResponse>("/auth/login", payload);
          const { user, token } = response.data.data;
          
          localStorage.setItem("kostify_token", token);
          set({ user, token, isAuthenticated: true, isLoading: false });
          return response.data;
        } catch (error: any) {
          set({ isLoading: false });
          throw error;
        }
      },

      register: async (payload) => {
        set({ isLoading: true });
        try {
          const response = await apiClient.post<AuthResponse>("/auth/register", payload);
          const { user, token } = response.data.data;
          
          localStorage.setItem("kostify_token", token);
          set({ user, token, isAuthenticated: true, isLoading: false });
          return response.data;
        } catch (error: any) {
          set({ isLoading: false });
          throw error;
        }
      },

      logout: () => {
        localStorage.removeItem("kostify_token");
        set({ user: null, token: null, isAuthenticated: false });
      },

      setUser: (user) => set({ user }),

      checkAuth: () => {
        const token = localStorage.getItem("kostify_token");
        if (!token) {
          set({ user: null, token: null, isAuthenticated: false });
        }
      },
    }),
    {
      name: "kostify-auth-storage",
      storage: createJSONStorage(() => localStorage),
    }
  )
);
