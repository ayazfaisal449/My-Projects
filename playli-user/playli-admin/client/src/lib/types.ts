import type { User, Event, Payment, Report, Subscription, EventMessage } from "@shared/schema";

export interface DashboardMetrics {
  totalUsers: number;
  totalEvents: number;
  paidUsers: number;
}

export interface PaymentWithUser extends Payment {
  user: User | null;
}

export interface ReportWithData extends Report {
  reportedBy: User | null;
  event: Event | null;
}

export interface EventMessageWithUser extends EventMessage {
  user: User | null;
}

export interface EventWithOrganizer extends Event {
  organizer?: User | null;
}
