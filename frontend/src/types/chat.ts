export interface ChatThread {
  id: string;
  thread_id: string;
  participant_one: string;
  participant_two: string;
  other_participant_name: string;
  other_participant_avatar: string | null;
  kost_id: string;
  kost_name: string;
  last_message: string;
  last_message_at: string;
  unread_count: number;
}

export interface ChatMessage {
  id: string;
  thread_id: string;
  sender_id: string;
  sender_name: string;
  sender_avatar: string | null;
  message: string;
  type: "text" | "image" | "kost";
  attachment: string | null;
  is_read: boolean;
  created_at: string;
}

export interface SendMessagePayload {
  receiver_id: string;
  message: string;
  kost_id?: string;
}
