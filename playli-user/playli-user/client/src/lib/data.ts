import { Friend, Event,RequestedEvent } from './types';

export const friends: Friend[] = [
  {
    id: 1,
    name: 'Carolyn Collins',
    avatar: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    status: 'Active Now',
    alleventstatus: 'Requested'
  },
  {
    id: 2,
    name: 'Rachel Jordan',
    avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    status: 'Just Now',
    alleventstatus: 'Requested'
  },
  {
    id: 3,
    name: 'Marilyn Valdez',
    avatar: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    status: 'Just Now',
    alleventstatus: 'Requested'
  },
  {
    id: 4,
    name: 'Alex Williams',
    avatar: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    status: 'Just Now',
    alleventstatus: 'Requested'
  },
  {
    id: 5,
    name: 'Natasha Sullivan',
    avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    status: 'Just Now',
    alleventstatus: 'Requested'
  },
  {
    id: 6,
    name: 'Rebecca McDonald',
    avatar: 'https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    status: 'Just Now',
    alleventstatus: 'Requested'
  },
  {
    id: 7,
    name: 'Ruth Freeman',
    avatar: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    status: 'Just Now',
    alleventstatus: 'Requested'
  },
  {
    id: 8,
    name: 'Patrick Wagner',
    avatar: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    status: 'Active Now',
    alleventstatus: 'Requested'
  }
];
export const sampleRequestedEvents: RequestedEvent[] = [
  { id: "E - 1234", name: "Event 01", sport: "Football", date: "01/06/2025", location: "123 Main Street", noOfRequests: '5' },
  { id: "E - 1234", name: "Event 02", sport: "Basketball", date: "02/06/2025", location: "123 Main Street", noOfRequests: '3' },
  { id: "E - 1234", name: "Event 03", sport: "Tennis", date: "03/06/2025", location: "123 Main Street", noOfRequests: '3' },
  { id: "E - 1234", name: "Event 04", sport: "Cricket", date: "04/06/2025", location: "123 Main Street", noOfRequests: '4' },
  { id: "E - 1234", name: "Event 05", sport: "Hockey", date: "05/06/2025", location: "123 Main Street", noOfRequests: '5' },
  { id: "E - 1234", name: "Event 06", sport: "Volleyball", date: "06/06/2025", location: "123 Main Street", noOfRequests: '6' },
  { id: "E - 1234", name: "Event 07", sport: "Cricket", date: "07/06/2025", location: "123 Main Street", noOfRequests: '7' },
  { id: "E - 1234", name: "Event 08", sport: "Badminton", date: "08/06/2025", location: "123 Main Street", noOfRequests: '4' },
  { id: "E - 1234", name: "Event 09", sport: "Football", date: "09/06/2025", location: "123 Main Street", noOfRequests: '2' },
  { id: "E - 1234", name: "Event 10", sport: "Basketball", date: "10/06/2025", location: "123 Main Street", noOfRequests:' 7 '},
];

export const yourEvents: Event[] = [
  {
    id: 'E-1234',
    name: 'Event 01',
    sportsType: 'Football',
    eventDate: '01/06/2025',
    planType: 'Pro Boosted',
    remainingTime: '12 Hours',
    status: 'Active',
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Basketball',
    plan: 'Pro Boosted',
    organizer: {
      name: '',
      avatar: ''
    },
    alleventstatus: 'Requested'
  },
  {
    id: 'E-1235',
    name: 'Event 02',
    sportsType: 'Basketball',
    eventDate: '02/06/2025',
    planType: 'Standard Boosted',
    remainingTime: '3 Days',
    status: 'Completed',
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Basketball',
    plan: 'Standard Boosted',
    organizer: {
      name: '',
      avatar: ''
    },
    alleventstatus: 'Rejected'
  },
  {
    id: 'E-1236',
    name: 'Event 03',
    sportsType: 'Tennis',
    eventDate: '03/06/2025',
    planType: 'Light Boosted',
    remainingTime: '0 Days',
    status: 'Cancelled',
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Basketball',
    plan: 'Light Boosted',
    organizer: {
      name: '',
      avatar: ''
    },
    alleventstatus: 'Pending'
  },
  {
    id: 'E-1237',
    name: 'Event 04',
    sportsType: 'Cricket',
    eventDate: '04/06/2025',
    planType: 'Benefits Of Boosting',
    remainingTime: '0 Days',
    status: 'Active',
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Cricket',
    plan: 'No Boosted',
    organizer: {
      name: '',
      avatar: ''
    },
    alleventstatus: 'Joined'
  },
  {
    id: 'E-1238',
    name: 'Event 05',
    sportsType: 'Hockey',
    eventDate: '05/06/2025',
    planType: 'No Boosted',
    remainingTime: '-',
    status: 'Completed',
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Hockey',
    plan: 'Pro Boosted',
    organizer: {
      name: '',
      avatar: ''
    },
    alleventstatus: 'Accepted'
  },
  {
    id: 'E-1239',
    name: 'Event 06',
    sportsType: 'Volleyball',
    eventDate: '06/06/2025',
    planType: 'Light Boosted',
    remainingTime: '3 Days',
    status: 'Cancelled',
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Football',
    plan: 'Standard Boosted',
    organizer: {
      name: '',
      avatar: ''
    },
    alleventstatus: 'Accepted'
  },
  {
    id: 'E-1240',
    name: 'Event 07',
    sportsType: 'Cricket',
    eventDate: '07/06/2025',
    planType: 'Pro Boosted',
    remainingTime: '12 Hours',
    status: 'Active',
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Badminton',
    plan: 'No Boosted',
    organizer: {
      name: '',
      avatar: ''
    },
    alleventstatus: 'Accepted'
  }
];

export const allEvents: Event[] = [
  {
    id: 'E-1234',
    name: 'Event 01',
    sportsType: 'Football',
    eventDate: '01/06/2025',
    planType: 'Pro Boosted',
    remainingTime: '12 Hours',
    status: 'Completed',
    organizer: {
      name: 'Francine Jackson',
      avatar: 'https://images.unsplash.com/photo-1494790108755-2616b612b577?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50'
    },
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Football',
    plan: 'Light Boosted',
    alleventstatus: 'Accepted'
  },
  {
    id: 'E-1235',
    name: 'Event 02',
    sportsType: 'Basketball',
    eventDate: '02/06/2025',
    planType: 'Standard Boosted',
    remainingTime: '3 Days',
    status: 'Active',
    organizer: {
      name: 'Sandra Cooper',
      avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50'
    },
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Tennis',
    plan: 'No Boosted',
    alleventstatus: 'Joined'
  },
  {
    id: 'E-1236',
    name: 'Event 03',
    sportsType: 'Tennis',
    eventDate: '03/06/2025',
    planType: 'Light Boosted',
    remainingTime: '0 Days',
    status: 'Pending',
    organizer: {
      name: 'Marie Hayes',
      avatar: 'https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50'
    },
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Football',
    plan: 'Light Boosted',
    alleventstatus: 'Joined'
  },
  {
    id: 'E-1237',
    name: 'Event 04',
    sportsType: 'Cricket',
    eventDate: '04/06/2025',
    planType: 'Benefits Of Boosting',
    remainingTime: '0 Days',
    status: 'Rejected',
    organizer: {
      name: 'Alex Henderson',
      avatar: 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50'
    },
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Tennis',
    plan: 'Light Boosted',
    alleventstatus: 'Rejected'
  },
  {
    id: 'E-1238',
    name: 'Event 05',
    sportsType: 'Hockey',
    eventDate: '05/06/2025',
    planType: 'No Boosted',
    remainingTime: '-',
    status: 'Requested',
    organizer: {
      name: 'Kyle Sanders',
      avatar: 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50'
    },
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Badminton',
    plan: 'Light Boosted',
    alleventstatus: 'Requested'
  },
  {
    id: 'E-1239',
    name: 'Event 06',
    sportsType: 'Volleyball',
    eventDate: '06/06/2025',
    planType: 'Light Boosted',
    remainingTime: '3 Days',
    status: 'Active',
    organizer: {
      name: 'Beatrice Henderson',
      avatar: 'https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50'
    },
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Basketball',
    plan: 'Light Boosted',
    alleventstatus: 'Joined'
  },
  {
    id: 'E-1240',
    name: 'Event 07',
    sportsType: 'Cricket',
    eventDate: '07/06/2025',
    planType: 'Pro Boosted',
    remainingTime: '12 Hours',
    status: 'Active',
    organizer: {
      name: 'Danielle Rivera',
      avatar: 'https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50'
    },
    date: '02/06/2025',
    image: 'https://images.unsplash.com/photo-1519345182560-3f2917c472ef?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
    location: '123 Main Street',
    sport: 'Football',
    plan: 'No Boosted',
    alleventstatus: 'Requested'
  },
  
];

export const currentUser = {
  id: 1,
  name: 'Joseph Water',
  avatar: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=50&h=50',
  status: 'ACTIVE NOW'
};
