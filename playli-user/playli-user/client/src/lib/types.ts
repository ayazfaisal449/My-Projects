export interface Friend {
  id: number;
  name: string;
  avatar: string;
  status: "Active Now" | "Just Now" | "Offline";
  alleventstatus:"Accepted" | "Joined" | "Pending" | "Rejected" | "Requested";
}
// src/types/index.ts or src/types/event.ts

// export type Event  {
//   _id: string;
//   name: string;
//   date: string; // ISO string format
//   location: string;
//   image: string;
//   status: "Upcoming" | "Completed" | "Cancelled";
//   organizer?: {
//     id: string;
//     name: string;
//     email?: string;
//   };
// };
export interface RequestedEvent  {
  id: string;
  name: string;
  sport: string;
  date: string;
  location: string;
  noOfRequests: string;
};

export interface Event {
  id: string;
  title: string;
  description?: string;
  sport_type_id: number;
  sport_type?: {
    id: number;
    name: string;
    icon?: string;
  };
  location: string;
  city?: string;
  state?: string;
  country?: string;
  zipcode?: string;
  date: string;
  time: string;
  max_participants: number;
  current_participants?: number;
  is_public: boolean;
  requires_approval: boolean;
  event_type: 'public' | 'private';
  age_min?: number;
  age_max?: number;
  gender?: 'male' | 'female' | 'mixed';
  status: 'upcoming' | 'ongoing' | 'completed' | 'cancelled';
  created_by: number;
  organizer?: {
    id: number;
    name: string;
    email: string;
    profile_picture?: string;
  };
  created_at: string;
  updated_at: string;
  
  // UI specific fields (computed)
  remainingTime?: string;
  planType?: string;
  image?: string;
  alleventstatus?: string;
}

export type EventTab =
  | "your-events"
  | "all-events"
  | "requested-events"
  | "received-invitation";

export type Module =
  | "dashboard"
  | "chat"
  | "reports"
  | "event-management"
  | "notifications"
  | "team-management"
  | "boosted-events"
  | "user-management"
  | "settings";
