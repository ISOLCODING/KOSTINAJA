export interface Review {
  id: string;
  kost_id: string;
  kost_name: string;
  user_id: string;
  user_name: string;
  user_avatar: string | null;
  booking_id: string;
  rating: number;
  comment: string;
  reply: string | null;
  reply_by: string | null;
  replied_at: string | null;
  photos: string[];
  created_at: string;
}

export interface CreateReviewPayload {
  kost_id: string;
  booking_id: string;
  rating: number;
  comment: string;
  photos: (File | string)[];
}
