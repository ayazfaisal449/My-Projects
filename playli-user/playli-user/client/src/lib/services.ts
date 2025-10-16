import api from './api';

// Auth Services
export const authService = {
  login: async (email: string, password: string) => {
    const response = await api.post('/auth/login', { email, password });
    return response.data;
  },
  
  register: async (userData: any) => {
    const response = await api.post('/auth/register', userData);
    return response.data;
  },
  
  logout: async () => {
    const response = await api.post('/auth/logout');
    return response.data;
  },
  
  getProfile: async () => {
    const response = await api.get('/user/profile');
    return response.data;
  }
};

// Event Services
export const eventService = {
  // Get all events
  getAllEvents: async (params?: any) => {
    const response = await api.get('/user/events', { params });
    return response.data;
  },
  
  // Get my events
  getMyEvents: async () => {
    const response = await api.get('/user/events/my-events');
    return response.data;
  },
  
  // Get participating events
  getParticipatingEvents: async () => {
    const response = await api.get('/user/events/participating');
    return response.data;
  },
  
  // Get requested events
  getRequestedEvents: async () => {
    const response = await api.get('/user/events/requested');
    return response.data;
  },
  
  // Get received invitations
  getReceivedInvitations: async () => {
    const response = await api.get('/user/events/received-invitations');
    return response.data;
  },
  
  // Create event
  createEvent: async (eventData: any) => {
    const response = await api.post('/user/events', eventData);
    return response.data;
  },
  
  // Join event
  joinEvent: async (eventId: string) => {
    const response = await api.post(`/user/events/${eventId}/join`);
    return response.data;
  },
  
  // Cancel event
  cancelEvent: async (eventId: string) => {
    const response = await api.post(`/user/events/${eventId}/cancel`);
    return response.data;
  },
  
  // Delete event
  deleteEvent: async (eventId: string) => {
    const response = await api.delete(`/user/events/${eventId}`);
    return response.data;
  },
  
  // Boost event
  boostEvent: async (eventId: string, boostData: any) => {
    const response = await api.post(`/user/events/${eventId}/boost`, boostData);
    return response.data;
  },
  
  // Get event participants
  getEventParticipants: async (eventId: string) => {
    const response = await api.get(`/user/events/${eventId}/participants`);
    return response.data;
  },
  
  // Accept participant request
  acceptParticipant: async (eventId: string, participantId: string) => {
    const response = await api.post(`/user/events/${eventId}/participants/${participantId}/accept`);
    return response.data;
  },
  
  // Reject participant request
  rejectParticipant: async (eventId: string, participantId: string) => {
    const response = await api.post(`/user/events/${eventId}/participants/${participantId}/reject`);
    return response.data;
  },
  
  // Invite users to event
  inviteUsers: async (eventId: string, userIds: string[]) => {
    const response = await api.post(`/user/events/${eventId}/invite-users`, { user_ids: userIds });
    return response.data;
  },
  
  // Accept invitation
  acceptInvitation: async (eventId: string, invitationId: string) => {
    const response = await api.post(`/user/events/${eventId}/invitations/${invitationId}/accept`);
    return response.data;
  },
  
  // Reject invitation
  rejectInvitation: async (eventId: string, invitationId: string) => {
    const response = await api.post(`/user/events/${eventId}/invitations/${invitationId}/reject`);
    return response.data;
  },

  // Get top events (boosted events)
  getTopEvents: async () => {
    const response = await api.get('/user/events/top');
    return response.data;
  },

  // Get recent events
  getRecentEvents: async () => {
    const response = await api.get('/user/events/recent');
    return response.data;
  }
};

// Team Services
export const teamService = {
  // Get all teams
  getAllTeams: async () => {
    const response = await api.get('/user/teams');
    return response.data;
  },
  
  // Create team
  createTeam: async (teamData: any) => {
    const response = await api.post('/user/teams', teamData);
    return response.data;
  },
  
  // Get team details
  getTeamDetails: async (teamId: string) => {
    const response = await api.get(`/user/teams/${teamId}`);
    return response.data;
  },
  
  // Update team
  updateTeam: async (teamId: string, teamData: any) => {
    const response = await api.put(`/user/teams/${teamId}`, teamData);
    return response.data;
  },
  
  // Delete team
  deleteTeam: async (teamId: string) => {
    const response = await api.delete(`/user/teams/${teamId}`);
    return response.data;
  },
  
  // Invite users to team
  inviteUsers: async (teamId: string, userIds: string[]) => {
    const response = await api.post(`/user/teams/${teamId}/invite-users`, { user_ids: userIds });
    return response.data;
  },
  
  // Accept team invitation
  acceptInvitation: async (teamId: string, invitationId: string) => {
    const response = await api.post(`/user/teams/${teamId}/invitations/${invitationId}/accept`);
    return response.data;
  },
  
  // Reject team invitation
  rejectInvitation: async (teamId: string, invitationId: string) => {
    const response = await api.post(`/user/teams/${teamId}/invitations/${invitationId}/reject`);
    return response.data;
  },
  
  // Create internal event
  createInternalEvent: async (teamId: string, eventData: any) => {
    const response = await api.post(`/user/teams/${teamId}/internal-events`, eventData);
    return response.data;
  },
  
  // Respond to internal event
  respondToInternalEvent: async (teamId: string, eventId: string, response: string) => {
    const apiResponse = await api.post(`/user/teams/${teamId}/internal-events/${eventId}/respond`, { response });
    return apiResponse.data;
  }
};

// Chat Services
export const chatService = {
  // Get chat dashboard
  getDashboard: async () => {
    const response = await api.get('/user/chat/dashboard');
    return response.data;
  },
  
  // Get chat statistics
  getStatistics: async () => {
    const response = await api.get('/user/chat/statistics');
    return response.data;
  },
  
  // Get conversations by type
  getConversationsByType: async (type: string, params?: any) => {
    const response = await api.get(`/user/chat/conversations/${type}`, { params });
    return response.data;
  },
  
  // Get available users
  getAvailableUsers: async (params?: any) => {
    const response = await api.get('/user/chat/available-users', { params });
    return response.data;
  },
  
  // Get or create individual conversation
  getOrCreateIndividualConversation: async (userId: string) => {
    const response = await api.get(`/user/chat/individual/${userId}`);
    return response.data;
  },
  
  // Get event conversation
  getEventConversation: async (eventId: string) => {
    const response = await api.get(`/user/chat/events/${eventId}/conversation`);
    return response.data;
  },
  
  // Get team conversation
  getTeamConversation: async (teamId: string) => {
    const response = await api.get(`/user/chat/teams/${teamId}/conversation`);
    return response.data;
  },
  
  // Get conversation with messages
  getConversationWithMessages: async (conversationId: string, params?: any) => {
    const response = await api.get(`/user/chat/conversations/${conversationId}/messages`, { params });
    return response.data;
  },
  
  // Send message
  sendMessage: async (conversationId: string, messageData: any) => {
    const response = await api.post(`/user/conversations/${conversationId}/messages`, messageData);
    return response.data;
  },
  
  // Get messages
  getMessages: async (conversationId: string, params?: any) => {
    const response = await api.get(`/user/conversations/${conversationId}/messages`, { params });
    return response.data;
  },
  
  // Mark message as read
  markMessageAsRead: async (conversationId: string, messageId: string) => {
    const response = await api.post(`/user/conversations/${conversationId}/messages/${messageId}/read`);
    return response.data;
  },
  
  // Mark all messages as read
  markAllMessagesAsRead: async (conversationId: string) => {
    const response = await api.post(`/user/conversations/${conversationId}/messages/mark-all-read`);
    return response.data;
  },
  
  // Get unread count
  getUnreadCount: async (conversationId: string) => {
    const response = await api.get(`/user/conversations/${conversationId}/messages/unread-count`);
    return response.data;
  },
  
  // Get total unread count
  getTotalUnreadCount: async () => {
    const response = await api.get('/user/messages/total-unread-count');
    return response.data;
  },
  
  // Search messages
  searchMessages: async (query: string, params?: any) => {
    const response = await api.get('/user/messages/search', { params: { query, ...params } });
    return response.data;
  }
};

// Sport Types Service
export const sportTypeService = {
  // Get all sport types
  getAllSportTypes: async () => {
    const response = await api.get('/sport-types');
    return response.data;
  },
  
  // Get popular sport types
  getPopularSportTypes: async () => {
    const response = await api.get('/sport-types/popular');
    return response.data;
  },
  
  // Get sport type by ID
  getSportTypeById: async (id: string) => {
    const response = await api.get(`/sport-types/${id}`);
    return response.data;
  }
};
