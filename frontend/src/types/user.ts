export type UserRole = "admin" | "pemilik" | "pencari";

export interface User {
  id: string;
  name: string;
  email: string;
  role: UserRole;
  phone: string;
  avatar: string | null;
  address: string | null;
  status: "active" | "inactive";
  created_at: string;
}

export interface LoginPayload {
  email: string;
  password: string;
}

export interface RegisterPayload {
  name: string;
  email: string;
  password: string;
  password_confirmation: string;
  phone: string;
  role: UserRole;
}

export interface AuthResponse {
  status: string;
  data: {
    token: string;
    user: User;
  };
}
