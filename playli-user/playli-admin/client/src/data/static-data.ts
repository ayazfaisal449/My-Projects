export interface Event {
  id: number;
  organizerName: string;
  organizerAvatar: string;
  eventName: string;
  paymentStatus: string;
  totalUsers: number;
}

export interface Participant {
  id: number;
  name: string;
  avatar: string;
  status: string;
  sportsType: string;
  eventName: string;
  skillLevel: string;
  eventStartDate: string;
  eventEndDate: string;
  totalMembers: number;
  eventLocation: string;
  eventType: string;
  paymentPlan: string;
}

export interface Report {
  id: string;
  reportedBy: {
    name: string;
    avatar: string;
  };
  whatWasReported: string;
  date: string;
  eventLink: string;
  status: 'Open' | 'Close';
}

export interface SubscriptionPlan {
  id: number;
  planName: string;
  features: string;
  price: string;
}

export interface UserProfile {
  fullName: string;
  email: string;
  gender: string;
  phoneNumber: string;
  dateOfBirth: string;
  address: string;
  avatar: string;
}

export const events: Event[] = [
  {
    id: 1,
    organizerName: "Francine Jackson",
    organizerAvatar: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&h=100",
    eventName: "Europa Gala",
    paymentStatus: "Standard Boosted",
    totalUsers: 95
  },
  {
    id: 2,
    organizerName: "Sandra Cooper",
    organizerAvatar: "https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&h=100",
    eventName: "FestiEU",
    paymentStatus: "Light Boosted",
    totalUsers: 10
  },
  {
    id: 3,
    organizerName: "Maria Hayes",
    organizerAvatar: "https://images.unsplash.com/photo-1607746882042-944635dfe10e?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&h=100",
    eventName: "Europa Gala",
    paymentStatus: "Pro Boosted",
    totalUsers: 12
  }
];

export const eventParticipants: Record<number, Participant[]> = {
  1: [
    {
      id: 1,
      name: "Kyle Sanders",
      avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100",
      status: "User",
      sportsType: "Football",
      eventName: "Event 01",
      skillLevel: "Beginner",
      eventStartDate: "03/06/2025",
      eventEndDate: "05/06/2025",
      totalMembers: 10,
      eventLocation: "5219 Yoshiko Shoal, Leschfurt, Hawaii, 06309, USA",
      eventType: "Europa Gala",
      paymentPlan: "Standard Boosted"
    },
    {
      id: 2,
      name: "Beatrice Henderson",
      avatar: "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100",
      status: "User",
      sportsType: "Football",
      eventName: "Event 01",
      skillLevel: "Intermediate",
      eventStartDate: "03/06/2025",
      eventEndDate: "05/06/2025",
      totalMembers: 10,
      eventLocation: "5219 Yoshiko Shoal, Leschfurt, Hawaii, 06309, USA",
      eventType: "Europa Gala",
      paymentPlan: "Standard Boosted"
    },
    {
      id: 3,
      name: "Danielle Rivera",
      avatar: "https://images.unsplash.com/photo-1494790108755-2616b612b3e9?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100",
      status: "User",
      sportsType: "Football",
      eventName: "Event 01",
      skillLevel: "Advanced",
      eventStartDate: "03/06/2025",
      eventEndDate: "05/06/2025",
      totalMembers: 10,
      eventLocation: "5219 Yoshiko Shoal, Leschfurt, Hawaii, 06309, USA",
      eventType: "Europa Gala",
      paymentPlan: "Standard Boosted"
    },
    {
      id: 4,
      name: "Anthony Gordon",
      avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100",
      status: "User",
      sportsType: "Football",
      eventName: "Event 01",
      skillLevel: "Beginner",
      eventStartDate: "03/06/2025",
      eventEndDate: "05/06/2025",
      totalMembers: 10,
      eventLocation: "5219 Yoshiko Shoal, Leschfurt, Hawaii, 06309, USA",
      eventType: "Europa Gala",
      paymentPlan: "Standard Boosted"
    }
  ],
  2: [
    {
      id: 5,
      name: "Emma Watson",
      avatar: "https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100",
      status: "User",
      sportsType: "Football",
      eventName: "Event 02",
      skillLevel: "Intermediate",
      eventStartDate: "10/06/2025",
      eventEndDate: "12/06/2025",
      totalMembers: 10,
      eventLocation: "123 Main Street, New York, NY, 10001, USA",
      eventType: "FestiEU",
      paymentPlan: "Light Boosted"
    },
    {
      id: 6,
      name: "John Smith",
      avatar: "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100",
      status: "User",
      sportsType: "Football",
      eventName: "Event 02",
      skillLevel: "Beginner",
      eventStartDate: "10/06/2025",
      eventEndDate: "12/06/2025",
      totalMembers: 10,
      eventLocation: "123 Main Street, New York, NY, 10001, USA",
      eventType: "FestiEU",
      paymentPlan: "Light Boosted"
    }
  ],
  3: [
    {
      id: 7,
      name: "Sarah Johnson",
      avatar: "https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100",
      status: "User",
      sportsType: "Football",
      eventName: "Event 03",
      skillLevel: "Advanced",
      eventStartDate: "15/06/2025",
      eventEndDate: "17/06/2025",
      totalMembers: 12,
      eventLocation: "456 Oak Avenue, Los Angeles, CA, 90210, USA",
      eventType: "Europa Gala",
      paymentPlan: "Pro Boosted"
    },
    {
      id: 8,
      name: "Mike Wilson",
      avatar: "https://images.unsplash.com/photo-1506794778202-cad84cf45f1d?ixlib=rb-4.0.3&auto=format&fit=crop&w=100&h=100",
      status: "User",
      sportsType: "Football",
      eventName: "Event 03",
      skillLevel: "Intermediate",
      eventStartDate: "15/06/2025",
      eventEndDate: "17/06/2025",
      totalMembers: 12,
      eventLocation: "456 Oak Avenue, Los Angeles, CA, 90210, USA",
      eventType: "Europa Gala",
      paymentPlan: "Pro Boosted"
    }
  ]
};

export const reports: Report[] = [
  {
    id: "0010",
    reportedBy: {
      name: "Francine Jackson",
      avatar: "https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&h=100"
    },
    whatWasReported: "Football Event",
    date: "01/06/2025",
    eventLink: "Event A",
    status: "Close"
  },
  {
    id: "1234",
    reportedBy: {
      name: "Sandra Cooper",
      avatar: "https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&h=100"
    },
    whatWasReported: "Football Event",
    date: "02/06/2025",
    eventLink: "Event B",
    status: "Open"
  },
  {
    id: "0243",
    reportedBy: {
      name: "Maria Hayes",
      avatar: "https://images.unsplash.com/photo-1607746882042-944635dfe10e?ixlib=rb-4.0.3&ixid=MnwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8&auto=format&fit=crop&w=100&h=100"
    },
    whatWasReported: "Football Event",
    date: "03/06/2025",
    eventLink: "Event C",
    status: "Open"
  }
];

export const subscriptionPlans: SubscriptionPlan[] = [
  {
    id: 1,
    planName: "Light Boosted",
    features: "Lorem Ipsum",
    price: "€1.99"
  },
  {
    id: 2,
    planName: "Standard Boosted",
    features: "Lorem Ipsum",
    price: "€4.99"
  },
  {
    id: 3,
    planName: "Pro Boosted",
    features: "Lorem Ipsum",
    price: "€8.99"
  }
];

export const userProfile: UserProfile = {
  fullName: "Josephin Water",
  email: "Josephin@gmail.com",
  gender: "Female",
  phoneNumber: "(307)97-6191",
  dateOfBirth: "11/12/1999",
  address: "1680 Labaria Light Suite 672",
  avatar: "https://pixabay.com/get/gfabd42c767cff5610b1aef32ec1198c5d74320040801a6714a287b120c3cb695f82aa6ae861fa11b03cd62a3fa60271301229df1a1d5cd2224b8f7af8c26260a_1280.jpg"
};

export const chatMessages = [
  {
    id: 1,
    sender: "user",
    message: "Lorem ipsum dolor sit amet, consectetur adipiscing",
    time: "10:00"
  },
  {
    id: 2,
    sender: "other",
    message: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut",
    time: "10:00"
  },
  {
    id: 3,
    sender: "user",
    message: "Lorem ipsum dolor sit amet, consectetur adipiscing",
    time: "10:00"
  },
  {
    id: 4,
    sender: "other",
    message: "Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.",
    time: "10:00"
  }
];
