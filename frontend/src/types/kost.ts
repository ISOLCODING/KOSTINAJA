import { User } from "./user";

export type TipeKost = "male" | "female" | "mixed";

export interface Kost {
  id: string;
  owner_id: string;
  slug: string;
  name: string;
  address: string;
  city: string;
  type: TipeKost;
  total_rooms: number;
  available_rooms: number;
  price_monthly: number;
  price_weekly: number | null;
  price_daily: number | null;
  description: string;
  facilities: string[];
  main_photo: string;
  gallery_photos: string[];
  average_rating: number;
  total_reviews: number;
  featured: boolean;
  status: "active" | "inactive";
  created_at: string;
  owner?: User;
}

export interface KostFilters {
  search?: string;
  city?: string;
  type?: TipeKost;
  min_price?: number;
  max_price?: number;
  facilities?: string[];
  featured?: boolean;
  page?: number;
  limit?: number;
}

export interface CreateKostPayload {
  name: string;
  address: string;
  city: string;
  type: TipeKost;
  total_rooms: number;
  price_monthly: number;
  facilities: string[];
  description: string;
  main_photo: File | string;
  gallery_photos: (File | string)[];
}
