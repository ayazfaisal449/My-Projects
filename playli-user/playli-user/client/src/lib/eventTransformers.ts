import { Event } from './types';

// Transform API event data to match UI component expectations
export const transformApiEventToUI = (apiEvent: any): Event => {
  return {
    id: apiEvent.id?.toString() || '',
    title: apiEvent.title || apiEvent.name || '',
    description: apiEvent.description || '',
    sport_type_id: apiEvent.sport_type_id || 0,
    sport_type: apiEvent.sport_type || { id: 0, name: 'Unknown' },
    location: apiEvent.location || '',
    city: apiEvent.city || '',
    state: apiEvent.state || '',
    country: apiEvent.country || '',
    zipcode: apiEvent.zipcode || '',
    date: apiEvent.date || '',
    time: apiEvent.time || '',
    max_participants: apiEvent.max_participants || 0,
    current_participants: apiEvent.current_participants || 0,
    is_public: apiEvent.is_public || false,
    requires_approval: apiEvent.requires_approval || false,
    event_type: apiEvent.event_type || 'public',
    age_min: apiEvent.age_min,
    age_max: apiEvent.age_max,
    gender: apiEvent.gender || 'mixed',
    status: apiEvent.status || 'upcoming',
    created_by: apiEvent.created_by || 0,
    organizer: apiEvent.organizer || { id: 0, name: 'Unknown', email: '' },
    created_at: apiEvent.created_at || '',
    updated_at: apiEvent.updated_at || '',
    
    // UI specific fields (computed)
    remainingTime: calculateRemainingTime(apiEvent.date, apiEvent.time),
    planType: apiEvent.boost_plan?.name || 'Standard',
    image: apiEvent.image || '/default-event.jpg',
    
    // Legacy fields for backward compatibility
    name: apiEvent.title || apiEvent.name || '',
    sport: apiEvent.sport_type?.name || 'Unknown',
    sportsType: apiEvent.sport_type?.name || 'Unknown',
    eventDate: apiEvent.date || '',
    plan: apiEvent.boost_plan?.name || 'Standard',
    alleventstatus: getEventStatus(apiEvent),
  };
};

// Calculate remaining time until event
const calculateRemainingTime = (date: string, time: string): string => {
  if (!date) return 'Unknown';
  
  const eventDateTime = new Date(`${date}T${time || '00:00:00'}`);
  const now = new Date();
  const diffMs = eventDateTime.getTime() - now.getTime();
  
  if (diffMs < 0) return 'Past';
  
  const diffDays = Math.floor(diffMs / (1000 * 60 * 60 * 24));
  const diffHours = Math.floor((diffMs % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
  
  if (diffDays > 0) return `${diffDays} Days`;
  if (diffHours > 0) return `${diffHours} Hours`;
  return 'Less than 1 hour';
};

// Get event status for UI
const getEventStatus = (apiEvent: any): string => {
  // Map API status to UI status
  switch (apiEvent.status) {
    case 'upcoming':
      return 'Active';
    case 'ongoing':
      return 'Active';
    case 'completed':
      return 'Completed';
    case 'cancelled':
      return 'Cancelled';
    default:
      return 'Active';
  }
};

// Transform multiple events
export const transformApiEventsToUI = (apiEvents: any[]): Event[] => {
  return apiEvents.map(transformApiEventToUI);
};
