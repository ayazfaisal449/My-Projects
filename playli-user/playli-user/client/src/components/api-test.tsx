import React, { useState, useEffect } from 'react';
import { authService, eventService, chatService, sportTypeService } from '@/lib/services';
import { pollingService } from '@/lib/polling';
import { config } from '@/lib/config';

const ApiTest: React.FC = () => {
  const [isLoggedIn, setIsLoggedIn] = useState(false);
  const [testResults, setTestResults] = useState<any>({});
  const [loading, setLoading] = useState(false);

  // Test login
  const testLogin = async () => {
    setLoading(true);
    try {
      const response = await authService.login('user@playli.com', 'user123');
      localStorage.setItem('access_token', response.data.access_token);
      setIsLoggedIn(true);
      setTestResults(prev => ({ ...prev, login: '✅ Success' }));
    } catch (error) {
      setTestResults(prev => ({ ...prev, login: '❌ Failed: ' + error.message }));
    }
    setLoading(false);
  };

  // Test sport types (public endpoint)
  const testSportTypes = async () => {
    setLoading(true);
    try {
      const response = await sportTypeService.getAllSportTypes();
      setTestResults(prev => ({ ...prev, sportTypes: '✅ Success: ' + response.data.length + ' types' }));
    } catch (error) {
      setTestResults(prev => ({ ...prev, sportTypes: '❌ Failed: ' + error.message }));
    }
    setLoading(false);
  };

  // Test events API
  const testEvents = async () => {
    setLoading(true);
    try {
      const response = await eventService.getAllEvents();
      setTestResults(prev => ({ ...prev, events: '✅ Success: ' + response.data.length + ' events' }));
    } catch (error) {
      setTestResults(prev => ({ ...prev, events: '❌ Failed: ' + error.message }));
    }
    setLoading(false);
  };

  // Test chat dashboard
  const testChatDashboard = async () => {
    setLoading(true);
    try {
      const response = await chatService.getDashboard();
      setTestResults(prev => ({ ...prev, chatDashboard: '✅ Success' }));
    } catch (error) {
      setTestResults(prev => ({ ...prev, chatDashboard: '❌ Failed: ' + error.message }));
    }
    setLoading(false);
  };

  // Test polling
  const testPolling = () => {
    let count = 0;
    pollingService.startPolling('test-polling', async () => {
      count++;
      setTestResults(prev => ({ ...prev, polling: `✅ Polling active (${count} calls)` }));
      
      if (count >= 3) {
        pollingService.stopPolling('test-polling');
        setTestResults(prev => ({ ...prev, polling: '✅ Polling test completed' }));
      }
    }, 2000);
  };

  // Test profile
  const testProfile = async () => {
    setLoading(true);
    try {
      const response = await authService.getProfile();
      setTestResults(prev => ({ ...prev, profile: '✅ Success: ' + response.data.name }));
    } catch (error) {
      setTestResults(prev => ({ ...prev, profile: '❌ Failed: ' + error.message }));
    }
    setLoading(false);
  };

  // Clear results
  const clearResults = () => {
    setTestResults({});
  };

  // Logout
  const handleLogout = () => {
    localStorage.removeItem('access_token');
    setIsLoggedIn(false);
    setTestResults({});
    pollingService.stopAllPolling();
  };

  return (
    <div className="p-6 max-w-4xl mx-auto">
      <h1 className="text-2xl font-bold mb-6">API Integration Test</h1>
      
      {/* Connection Status */}
      <div className="mb-6 p-4 bg-gray-100 rounded-lg">
        <h2 className="text-lg font-semibold mb-2">Connection Status</h2>
        <p><strong>Backend URL:</strong> {config.API_BASE_URL}</p>
        <p><strong>Status:</strong> {isLoggedIn ? '🟢 Connected' : '🔴 Not Connected'}</p>
      </div>

      {/* Test Buttons */}
      <div className="mb-6">
        <h2 className="text-lg font-semibold mb-4">API Tests</h2>
        <div className="grid grid-cols-2 md:grid-cols-3 gap-4">
          <button
            onClick={testLogin}
            disabled={loading || isLoggedIn}
            className="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 disabled:bg-gray-400"
          >
            Test Login
          </button>
          
          <button
            onClick={testSportTypes}
            disabled={loading}
            className="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600 disabled:bg-gray-400"
          >
            Test Sport Types
          </button>
          
          <button
            onClick={testEvents}
            disabled={loading || !isLoggedIn}
            className="px-4 py-2 bg-purple-500 text-white rounded hover:bg-purple-600 disabled:bg-gray-400"
          >
            Test Events
          </button>
          
          <button
            onClick={testChatDashboard}
            disabled={loading || !isLoggedIn}
            className="px-4 py-2 bg-orange-500 text-white rounded hover:bg-orange-600 disabled:bg-gray-400"
          >
            Test Chat
          </button>
          
          <button
            onClick={testProfile}
            disabled={loading || !isLoggedIn}
            className="px-4 py-2 bg-teal-500 text-white rounded hover:bg-teal-600 disabled:bg-gray-400"
          >
            Test Profile
          </button>
          
          <button
            onClick={testPolling}
            disabled={loading || !isLoggedIn}
            className="px-4 py-2 bg-red-500 text-white rounded hover:bg-red-600 disabled:bg-gray-400"
          >
            Test Polling
          </button>
        </div>
      </div>

      {/* Results */}
      <div className="mb-6">
        <div className="flex justify-between items-center mb-4">
          <h2 className="text-lg font-semibold">Test Results</h2>
          <div className="space-x-2">
            <button
              onClick={clearResults}
              className="px-3 py-1 bg-gray-500 text-white rounded hover:bg-gray-600"
            >
              Clear
            </button>
            {isLoggedIn && (
              <button
                onClick={handleLogout}
                className="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600"
              >
                Logout
              </button>
            )}
          </div>
        </div>
        
        <div className="bg-gray-50 p-4 rounded-lg">
          {Object.keys(testResults).length === 0 ? (
            <p className="text-gray-500">No tests run yet. Click a test button above.</p>
          ) : (
            <div className="space-y-2">
              {Object.entries(testResults).map(([key, value]) => (
                <div key={key} className="flex justify-between">
                  <span className="font-medium capitalize">{key}:</span>
                  <span>{value}</span>
                </div>
              ))}
            </div>
          )}
        </div>
      </div>

      {/* Instructions */}
      <div className="bg-blue-50 p-4 rounded-lg">
        <h3 className="font-semibold mb-2">Instructions:</h3>
        <ol className="list-decimal list-inside space-y-1 text-sm">
          <li>Make sure your Laravel backend is running on <code>http://playli-backend.test</code></li>
          <li>Click "Test Login" first (uses test user: user1@test.com / password)</li>
          <li>Then test other APIs to verify integration</li>
          <li>Check the results above for success/failure status</li>
        </ol>
      </div>
    </div>
  );
};

export default ApiTest;
