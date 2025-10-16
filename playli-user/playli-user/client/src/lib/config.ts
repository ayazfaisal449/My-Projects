export const config = {
  // API Configuration
  API_BASE_URL: import.meta.env.VITE_API_BASE_URL || 'http://playli-backend.test/api',
  
  // Polling Configuration
  POLLING_INTERVALS: {
    CHAT_DASHBOARD: 5000,      // 5 seconds
    UNREAD_COUNT: 3000,        // 3 seconds
    MESSAGES: 2000,            // 2 seconds
    EVENTS: 10000,             // 10 seconds
    TEAMS: 10000,              // 10 seconds
  },
  
  // Real-time Configuration
  REAL_TIME: {
    ENABLED: true,
    METHOD: 'polling', // 'polling' | 'sse' | 'websocket'
  }
};
