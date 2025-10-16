import { pgTable, text, serial, integer, boolean, timestamp } from "drizzle-orm/pg-core";
import { createInsertSchema } from "drizzle-zod";
import { z } from "zod";

export const users = pgTable("users", {
  id: serial("id").primaryKey(),
  username: text("username").notNull().unique(),
  password: text("password").notNull(),
  name: text("name").notNull(),
  avatar: text("avatar"),
  status: text("status").default("offline"),
});

export const events = pgTable("events", {
  id: serial("id").primaryKey(),
  eventId: text("event_id").notNull().unique(),
  name: text("name").notNull(),
  sportsType: text("sports_type").notNull(),
  eventDate: text("event_date").notNull(),
  planType: text("plan_type").notNull(),
  remainingTime: text("remaining_time"),
  status: text("status").notNull(),
  organizerId: integer("organizer_id").references(() => users.id),
  location: text("location"),
  city: text("city"),
  country: text("country"),
  state: text("state"),
  zipcode: text("zipcode"),
  ageRange: text("age_range"),
  startDate: text("start_date"),
  endDate: text("end_date"),
  eventTime: text("event_time"),
  gender: text("gender"),
  eventType: text("event_type"),
  team: text("team"),
  description: text("description"),
  requiredUsers: integer("required_users"),
  createdAt: timestamp("created_at").defaultNow(),
});

export const insertUserSchema = createInsertSchema(users).pick({
  username: true,
  password: true,
  name: true,
  avatar: true,
});

export const insertEventSchema = createInsertSchema(events).omit({
  id: true,
  eventId: true,
  createdAt: true,
});

export type InsertUser = z.infer<typeof insertUserSchema>;
export type User = typeof users.$inferSelect;
export type InsertEvent = z.infer<typeof insertEventSchema>;
export type Event = typeof events.$inferSelect;
