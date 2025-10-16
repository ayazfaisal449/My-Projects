import React from 'react';
import { useEvents } from '@/hooks/useEvents';
import { Button } from '@/components/ui/button';
import { Card, CardContent, CardHeader, CardTitle } from '@/components/ui/card';

export default function EventsTest() {
  const {
    events,
    myEvents,
    participatingEvents,
    requestedEvents,
    receivedInvitations,
    loading,
    error,
    loadAllEvents,
    loadMyEvents,
    createEvent,
  } = useEvents();

  const handleCreateTestEvent = async () => {
    const testEventData = {
      title: 'Test Event',
      description: 'This is a test event created from the frontend',
      sport_type_id: 1,
      location: 'Test Location',
      date: '2025-01-15',
      time: '18:00:00',
      max_participants: 10,
      is_public: true,
      requires_approval: false,
      event_type: 'public',
      gender: 'mixed',
    };

    try {
      await createEvent(testEventData);
      console.log('Test event created successfully!');
    } catch (error) {
      console.error('Failed to create test event:', error);
    }
  };

  if (loading) {
    return (
      <div className="p-6">
        <div className="flex items-center justify-center">
          <div className="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
          <span className="ml-2">Loading events...</span>
        </div>
      </div>
    );
  }

  return (
    <div className="p-6 space-y-6">
      <h1 className="text-2xl font-bold">Events API Integration Test</h1>
      
      {error && (
        <div className="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
          <strong>Error:</strong> {error}
        </div>
      )}

      <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
        <Card>
          <CardHeader>
            <CardTitle>All Events</CardTitle>
          </CardHeader>
          <CardContent>
            <p className="text-2xl font-bold">{events.length}</p>
            <Button onClick={loadAllEvents} className="mt-2">
              Refresh
            </Button>
          </CardContent>
        </Card>

        <Card>
          <CardHeader>
            <CardTitle>My Events</CardTitle>
          </CardHeader>
          <CardContent>
            <p className="text-2xl font-bold">{myEvents.length}</p>
            <Button onClick={loadMyEvents} className="mt-2">
              Refresh
            </Button>
          </CardContent>
        </Card>

        <Card>
          <CardHeader>
            <CardTitle>Participating</CardTitle>
          </CardHeader>
          <CardContent>
            <p className="text-2xl font-bold">{participatingEvents.length}</p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader>
            <CardTitle>Requested</CardTitle>
          </CardHeader>
          <CardContent>
            <p className="text-2xl font-bold">{requestedEvents.length}</p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader>
            <CardTitle>Invitations</CardTitle>
          </CardHeader>
          <CardContent>
            <p className="text-2xl font-bold">{receivedInvitations.length}</p>
          </CardContent>
        </Card>

        <Card>
          <CardHeader>
            <CardTitle>Test Actions</CardTitle>
          </CardHeader>
          <CardContent>
            <Button onClick={handleCreateTestEvent} className="w-full">
              Create Test Event
            </Button>
          </CardContent>
        </Card>
      </div>

      {/* Display some events */}
      {events.length > 0 && (
        <Card>
          <CardHeader>
            <CardTitle>Sample Events</CardTitle>
          </CardHeader>
          <CardContent>
            <div className="space-y-2">
              {events.slice(0, 3).map((event) => (
                <div key={event.id} className="p-3 border rounded">
                  <h3 className="font-semibold">{event.title}</h3>
                  <p className="text-sm text-gray-600">
                    {event.sport_type?.name} • {event.location} • {event.date}
                  </p>
                  <p className="text-xs text-gray-500">
                    Status: {event.status} • Participants: {event.current_participants}/{event.max_participants}
                  </p>
                </div>
              ))}
            </div>
          </CardContent>
        </Card>
      )}
    </div>
  );
}
