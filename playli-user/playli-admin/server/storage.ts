import { 
  users, events, payments, reports, subscriptions, eventMessages,
  type User, type InsertUser, type Event, type InsertEvent,
  type Payment, type InsertPayment, type Report, type InsertReport,
  type Subscription, type InsertSubscription, type EventMessage, type InsertEventMessage
} from "@shared/schema";

export interface IStorage {
  // Users
  getUser(id: number): Promise<User | undefined>;
  getUserByUsername(username: string): Promise<User | undefined>;
  createUser(user: InsertUser): Promise<User>;
  updateUser(id: number, user: Partial<InsertUser>): Promise<User | undefined>;
  getUsers(): Promise<User[]>;

  // Events
  getEvent(id: number): Promise<Event | undefined>;
  createEvent(event: InsertEvent): Promise<Event>;
  getEvents(): Promise<Event[]>;
  getEventsByOrganizer(organizerId: number): Promise<Event[]>;

  // Payments
  getPayment(id: number): Promise<Payment | undefined>;
  createPayment(payment: InsertPayment): Promise<Payment>;
  getPayments(): Promise<Payment[]>;
  getPaymentsByUser(userId: number): Promise<Payment[]>;

  // Reports
  getReport(id: number): Promise<Report | undefined>;
  createReport(report: InsertReport): Promise<Report>;
  getReports(): Promise<Report[]>;
  updateReportStatus(id: number, status: string): Promise<Report | undefined>;

  // Subscriptions
  getSubscription(id: number): Promise<Subscription | undefined>;
  createSubscription(subscription: InsertSubscription): Promise<Subscription>;
  getSubscriptions(): Promise<Subscription[]>;
  deleteSubscription(id: number): Promise<boolean>;

  // Event Messages
  getEventMessages(eventId: number): Promise<EventMessage[]>;
  createEventMessage(message: InsertEventMessage): Promise<EventMessage>;

  // Dashboard metrics
  getDashboardMetrics(): Promise<{
    totalUsers: number;
    totalEvents: number;
    paidUsers: number;
  }>;
}

export class MemStorage implements IStorage {
  private users: Map<number, User>;
  private events: Map<number, Event>;
  private payments: Map<number, Payment>;
  private reports: Map<number, Report>;
  private subscriptions: Map<number, Subscription>;
  private eventMessages: Map<number, EventMessage>;
  private currentUserId: number;
  private currentEventId: number;
  private currentPaymentId: number;
  private currentReportId: number;
  private currentSubscriptionId: number;
  private currentMessageId: number;

  constructor() {
    this.users = new Map();
    this.events = new Map();
    this.payments = new Map();
    this.reports = new Map();
    this.subscriptions = new Map();
    this.eventMessages = new Map();
    this.currentUserId = 1;
    this.currentEventId = 1;
    this.currentPaymentId = 1;
    this.currentReportId = 1;
    this.currentSubscriptionId = 1;
    this.currentMessageId = 1;

    this.initializeData();
  }

  private initializeData() {
    // Initialize with sample data from the design
    const user1: User = {
      id: this.currentUserId++,
      username: "josephin.water",
      password: "password123",
      fullName: "Josephin Water",
      email: "josephin@gmail.com",
      gender: "Female",
      phoneNumber: "(307)187-8101",
      dateOfBirth: "11/3/1998",
      address: "1865 Lobello Light Suite 672",
      city: "",
      state: "",
      zipcode: "",
      role: "admin",
      avatar: "https://pixabay.com/get/ge89c7c16fecf6d17d3c7216e54a1a8d0f2476abdfdea75cb9a3ae97be72bb7d2cd0744b10835577cededef019de22033edc9c8c5a380370931e5808dfee0e114_1280.jpg",
      createdAt: new Date(),
    };

    const user2: User = {
      id: this.currentUserId++,
      username: "francine.jackson",
      password: "password123",
      fullName: "Francine Jackson",
      email: "francine.jackson@email.com",
      gender: "Female",
      phoneNumber: "(555)123-4567",
      dateOfBirth: "05/15/1992",
      address: "123 Main St",
      city: "New York",
      state: "NY",
      zipcode: "10001",
      role: "organizer",
      avatar: "https://pixabay.com/get/g8beb252bba4bba1f3a5c24c114161f94c767e9bdb73f6b79d5dbc35eaa85b3e47d9a404156c7f9379dc0e18901b421053a95423743998f552aaa077a3a5dab40_1280.jpg",
      createdAt: new Date(),
    };

    const user3: User = {
      id: this.currentUserId++,
      username: "sandra.cooper",
      password: "password123",
      fullName: "Sandra Cooper",
      email: "sandra.cooper@email.com",
      gender: "Female",
      phoneNumber: "(555)987-6543",
      dateOfBirth: "03/22/1988",
      address: "456 Oak Ave",
      city: "Los Angeles",
      state: "CA",
      zipcode: "90210",
      role: "player",
      avatar: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40&q=80",
      createdAt: new Date(),
    };

    this.users.set(user1.id, user1);
    this.users.set(user2.id, user2);
    this.users.set(user3.id, user3);

    // Add more users to reach 100 total
    for (let i = 4; i <= 100; i++) {
      const user: User = {
        id: this.currentUserId++,
        username: `user${i}`,
        password: "password123",
        fullName: `User ${i}`,
        email: `user${i}@email.com`,
        gender: i % 2 === 0 ? "Male" : "Female",
        phoneNumber: `(555)${String(i).padStart(3, '0')}-${String(i * 10).padStart(4, '0')}`,
        dateOfBirth: `0${(i % 12) + 1}/0${(i % 28) + 1}/199${(i % 10)}`,
        address: `${i} Street Name`,
        city: "City",
        state: "State",
        zipcode: "12345",
        role: i <= 60 ? "player" : "organizer",
        avatar: `https://api.dicebear.com/7.x/avataaars/svg?seed=${i}`,
        createdAt: new Date(),
      };
      this.users.set(user.id, user);
    }

    // Create events
    for (let i = 1; i <= 10; i++) {
      const event: Event = {
        id: this.currentEventId++,
        title: i === 1 ? "Europa Gala" : `Event ${i}`,
        description: i === 1 ? "Football tournament with international teams" : `Description for event ${i}`,
        image: "https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=200&q=80",
        organizerId: 2, // Francine Jackson
        price: "1.99",
        location: `Location ${i}`,
        eventDate: new Date(Date.now() + i * 24 * 60 * 60 * 1000),
        createdAt: new Date(),
      };
      this.events.set(event.id, event);
    }

    // Create payments for 60 paid users
    for (let i = 1; i <= 60; i++) {
      const payment: Payment = {
        id: this.currentPaymentId++,
        userId: i,
        paymentType: i % 3 === 0 ? "One Time" : i % 3 === 1 ? "Light Pay" : "Standard",
        paymentMethod: i % 3 === 0 ? "PayPal" : i % 3 === 1 ? "Stripe" : "Credit Card",
        amount: "1.99",
        startDate: new Date(),
        endDate: new Date(Date.now() + 30 * 24 * 60 * 60 * 1000),
        createdAt: new Date(),
      };
      this.payments.set(payment.id, payment);
    }

    // Create subscriptions
    const subscriptions = [
      { planName: "Light Boosted", features: "Lorem Ipsum", price: "1.99", duration: "1 month" },
      { planName: "Standard Boosted", features: "Lorem Ipsum", price: "4.99", duration: "1 month" },
      { planName: "Pro Boosted", features: "Lorem Ipsum", price: "8.99", duration: "1 month" },
    ];

    subscriptions.forEach(sub => {
      const subscription: Subscription = {
        id: this.currentSubscriptionId++,
        planName: sub.planName,
        features: sub.features,
        price: sub.price,
        duration: sub.duration,
        createdAt: new Date(),
      };
      this.subscriptions.set(subscription.id, subscription);
    });

    // Create reports
    const reports = [
      {
        reportId: "0010",
        reportedById: 2,
        reportedWhat: "Football Event",
        eventId: 1,
        eventLink: "Event A",
        status: "close",
        reason: "Fake Price",
        description: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod incididunt ut labore et dolore magna aliqua.",
      },
      {
        reportId: "1234",
        reportedById: 3,
        reportedWhat: "Football Event",
        eventId: 1,
        eventLink: "Event B",
        status: "open",
        reason: "Inappropriate Content",
        description: "This event contains inappropriate content that violates community guidelines.",
      },
    ];

    reports.forEach(rep => {
      const report: Report = {
        id: this.currentReportId++,
        reportId: rep.reportId,
        reportedById: rep.reportedById,
        reportedWhat: rep.reportedWhat,
        eventId: rep.eventId,
        eventLink: rep.eventLink,
        status: rep.status,
        reason: rep.reason,
        description: rep.description,
        createdAt: new Date(),
      };
      this.reports.set(report.id, report);
    });
  }

  async getUser(id: number): Promise<User | undefined> {
    return this.users.get(id);
  }

  async getUserByUsername(username: string): Promise<User | undefined> {
    return Array.from(this.users.values()).find(user => user.username === username);
  }

  async createUser(insertUser: InsertUser): Promise<User> {
    const id = this.currentUserId++;
    const user: User = { 
      ...insertUser, 
      id, 
      createdAt: new Date(),
      address: insertUser.address ?? null,
      role: insertUser.role ?? null,
      gender: insertUser.gender ?? null,
      phoneNumber: insertUser.phoneNumber ?? null,
      dateOfBirth: insertUser.dateOfBirth ?? null,
      city: insertUser.city ?? null,
      state: insertUser.state ?? null,
      zipcode: insertUser.zipcode ?? null,
      avatar: insertUser.avatar ?? null
    };
    this.users.set(id, user);
    return user;
  }

  async updateUser(id: number, userData: Partial<InsertUser>): Promise<User | undefined> {
    const user = this.users.get(id);
    if (!user) return undefined;
    
    const updatedUser = { ...user, ...userData };
    this.users.set(id, updatedUser);
    return updatedUser;
  }

  async getUsers(): Promise<User[]> {
    return Array.from(this.users.values());
  }

  async getEvent(id: number): Promise<Event | undefined> {
    return this.events.get(id);
  }

  async createEvent(insertEvent: InsertEvent): Promise<Event> {
    const id = this.currentEventId++;
    const event: Event = { 
      ...insertEvent, 
      id, 
      createdAt: new Date(),
      image: insertEvent.image ?? null,
      description: insertEvent.description ?? null,
      organizerId: insertEvent.organizerId ?? null,
      price: insertEvent.price ?? null,
      location: insertEvent.location ?? null,
      eventDate: insertEvent.eventDate ?? null
    };
    this.events.set(id, event);
    return event;
  }

  async getEvents(): Promise<Event[]> {
    return Array.from(this.events.values());
  }

  async getEventsByOrganizer(organizerId: number): Promise<Event[]> {
    return Array.from(this.events.values()).filter(event => event.organizerId === organizerId);
  }

  async getPayment(id: number): Promise<Payment | undefined> {
    return this.payments.get(id);
  }

  async createPayment(insertPayment: InsertPayment): Promise<Payment> {
    const id = this.currentPaymentId++;
    const payment: Payment = { 
      ...insertPayment, 
      id, 
      createdAt: new Date(),
      userId: insertPayment.userId ?? null,
      startDate: insertPayment.startDate ?? null,
      endDate: insertPayment.endDate ?? null
    };
    this.payments.set(id, payment);
    return payment;
  }

  async getPayments(): Promise<Payment[]> {
    return Array.from(this.payments.values());
  }

  async getPaymentsByUser(userId: number): Promise<Payment[]> {
    return Array.from(this.payments.values()).filter(payment => payment.userId === userId);
  }

  async getReport(id: number): Promise<Report | undefined> {
    return this.reports.get(id);
  }

  async createReport(insertReport: InsertReport): Promise<Report> {
    const id = this.currentReportId++;
    const report: Report = { 
      ...insertReport, 
      id, 
      createdAt: new Date(),
      status: insertReport.status ?? null,
      description: insertReport.description ?? null,
      reportedById: insertReport.reportedById ?? null,
      eventId: insertReport.eventId ?? null,
      eventLink: insertReport.eventLink ?? null,
      reason: insertReport.reason ?? null
    };
    this.reports.set(id, report);
    return report;
  }

  async getReports(): Promise<Report[]> {
    return Array.from(this.reports.values());
  }

  async updateReportStatus(id: number, status: string): Promise<Report | undefined> {
    const report = this.reports.get(id);
    if (!report) return undefined;
    
    const updatedReport = { ...report, status };
    this.reports.set(id, updatedReport);
    return updatedReport;
  }

  async getSubscription(id: number): Promise<Subscription | undefined> {
    return this.subscriptions.get(id);
  }

  async createSubscription(insertSubscription: InsertSubscription): Promise<Subscription> {
    const id = this.currentSubscriptionId++;
    const subscription: Subscription = { 
      ...insertSubscription, 
      id, 
      createdAt: new Date(),
      features: insertSubscription.features ?? null,
      duration: insertSubscription.duration ?? null
    };
    this.subscriptions.set(id, subscription);
    return subscription;
  }

  async getSubscriptions(): Promise<Subscription[]> {
    return Array.from(this.subscriptions.values());
  }

  async deleteSubscription(id: number): Promise<boolean> {
    return this.subscriptions.delete(id);
  }

  async getEventMessages(eventId: number): Promise<EventMessage[]> {
    return Array.from(this.eventMessages.values()).filter(msg => msg.eventId === eventId);
  }

  async createEventMessage(insertMessage: InsertEventMessage): Promise<EventMessage> {
    const id = this.currentMessageId++;
    const message: EventMessage = { 
      ...insertMessage, 
      id, 
      createdAt: new Date(),
      userId: insertMessage.userId ?? null,
      eventId: insertMessage.eventId ?? null
    };
    this.eventMessages.set(id, message);
    return message;
  }

  async getDashboardMetrics(): Promise<{ totalUsers: number; totalEvents: number; paidUsers: number; }> {
    return {
      totalUsers: this.users.size,
      totalEvents: this.events.size,
      paidUsers: new Set(Array.from(this.payments.values()).map(p => p.userId)).size,
    };
  }
}

export const storage = new MemStorage();
