class PollingService {
  private intervals: Map<string, NodeJS.Timeout> = new Map();
  
  startPolling(key: string, callback: () => Promise<void>, interval: number = 3000) {
    // Clear existing interval if any
    this.stopPolling(key);
    
    const intervalId = setInterval(async () => {
      try {
        await callback();
      } catch (error) {
        console.error(`Polling error for ${key}:`, error);
      }
    }, interval);
    
    this.intervals.set(key, intervalId);
  }
  
  stopPolling(key: string) {
    const intervalId = this.intervals.get(key);
    if (intervalId) {
      clearInterval(intervalId);
      this.intervals.delete(key);
    }
  }
  
  stopAllPolling() {
    this.intervals.forEach((intervalId) => {
      clearInterval(intervalId);
    });
    this.intervals.clear();
  }
}

export const pollingService = new PollingService();
