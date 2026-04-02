export type PointsType = "earned" | "spent" | "expired" | "adjustment";

export interface PointsBalance {
  balance: number;
  total_earned: number;
  total_spent: number;
}

export interface PointsTransaction {
  id: string;
  user_id: string;
  booking_id: string | null;
  type: PointsType;
  amount: number;
  balance_before: number;
  balance_after: number;
  description: string;
  created_at: string;
}
