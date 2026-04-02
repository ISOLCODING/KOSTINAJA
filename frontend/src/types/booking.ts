export type BookingStatus = "pending" | "confirmed" | "rejected" | "cancelled" | "completed" | "expired";

export interface Booking {
  id: string;
  booking_code: string;
  kost_id: string;
  kost_name: string;
  user_id: string;
  user_name: string;
  start_date: string;
  end_date: string;
  duration_months: number;
  total_price: number;
  discount: number;
  points_discount: number;
  final_price: number;
  status: BookingStatus;
  payment_proof: string | null;
  payment_method: string | null;
  notes: string | null;
  created_at: string;
}

export interface CreateBookingPayload {
  kost_id: string;
  start_date: string;
  duration_months: number;
  use_points: boolean;
  notes?: string;
}
