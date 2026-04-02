export type NotifikasiTipe = "booking" | "chat" | "review" | "points" | "system";

export interface Notifikasi {
  id: string;
  user_id: string;
  type: NotifikasiTipe;
  reference_id: string;
  title: string;
  message: string;
  link: string;
  is_read: boolean;
  created_at: string;
}
