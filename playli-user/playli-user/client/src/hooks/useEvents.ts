import { useState, useEffect } from 'react';
import { eventService } from '@/lib/services';
import { Event } from '@/lib/types';
import { transformApiEventsToUI } from '@/lib/eventTransformers';

export const useEvents = () => {
  const [events, setEvents] = useState<Event[]>([]);
  const [myEvents, setMyEvents] = useState<Event[]>([]);
  const [participatingEvents, setParticipatingEvents] = useState<Event[]>([]);
  const [requestedEvents, setRequestedEvents] = useState<Event[]>([]);
  const [receivedInvitations, setReceivedInvitations] = useState<Event[]>([]);
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState<string | null>(null);

  // Load all events
  const loadAllEvents = async () => {
    setLoading(true);
    setError(null);
    try {
      const response = await eventService.getAllEvents();
      setEvents(transformApiEventsToUI(response.data || []));
    } catch (err: any) {
      setError(err.response?.data?.message || err.message);
    } finally {
      setLoading(false);
    }
  };

  // Load my events
  const loadMyEvents = async () => {
    setLoading(true);
    setError(null);
    try {
      const response = await eventService.getMyEvents();
      setMyEvents(transformApiEventsToUI(response.data || []));
    } catch (err: any) {
      setError(err.response?.data?.message || err.message);
    } finally {
      setLoading(false);
    }
  };

  // Load participating events
  const loadParticipatingEvents = async () => {
    setLoading(true);
    setError(null);
    try {
      const response = await eventService.getParticipatingEvents();
      setParticipatingEvents(transformApiEventsToUI(response.data || []));
    } catch (err: any) {
      setError(err.response?.data?.message || err.message);
    } finally {
      setLoading(false);
    }
  };

  // Load requested events
  const loadRequestedEvents = async () => {
    setLoading(true);
    setError(null);
    try {
      const response = await eventService.getRequestedEvents();
      setRequestedEvents(transformApiEventsToUI(response.data || []));
    } catch (err: any) {
      setError(err.response?.data?.message || err.message);
    } finally {
      setLoading(false);
    }
  };

  // Load received invitations
  const loadReceivedInvitations = async () => {
    setLoading(true);
    setError(null);
    try {
      const response = await eventService.getReceivedInvitations();
      setReceivedInvitations(transformApiEventsToUI(response.data || []));
    } catch (err: any) {
      setError(err.response?.data?.message || err.message);
    } finally {
      setLoading(false);
    }
  };

  // Create event
  const createEvent = async (eventData: any) => {
    setLoading(true);
    setError(null);
    try {
      const response = await eventService.createEvent(eventData);
      // Reload events after creation
      await loadAllEvents();
      await loadMyEvents();
      return response.data;
    } catch (err: any) {
      setError(err.response?.data?.message || err.message);
      throw err;
    } finally {
      setLoading(false);
    }
  };

  // Join event
  const joinEvent = async (eventId: string) => {
    setLoading(true);
    setError(null);
    try {
      const response = await eventService.joinEvent(eventId);
      // Reload events after joining
      await loadAllEvents();
      await loadParticipatingEvents();
      return response.data;
    } catch (err: any) {
      setError(err.response?.data?.message || err.message);
      throw err;
    } finally {
      setLoading(false);
    }
  };

  // Cancel event
  const cancelEvent = async (eventId: string) => {
    setLoading(true);
    setError(null);
    try {
      const response = await eventService.cancelEvent(eventId);
      // Reload events after cancellation
      await loadAllEvents();
      await loadMyEvents();
      return response.data;
    } catch (err: any) {
      setError(err.response?.data?.message || err.message);
      throw err;
    } finally {
      setLoading(false);
    }
  };

  // Delete event
  const deleteEvent = async (eventId: string) => {
    setLoading(true);
    setError(null);
    try {
      const response = await eventService.deleteEvent(eventId);
      // Reload events after deletion
      await loadAllEvents();
      await loadMyEvents();
      return response.data;
    } catch (err: any) {
      setError(err.response?.data?.message || err.message);
      throw err;
    } finally {
      setLoading(false);
    }
  };

  // Boost event
  const boostEvent = async (eventId: string, boostData: any) => {
    setLoading(true);
    setError(null);
    try {
      const response = await eventService.boostEvent(eventId, boostData);
      // Reload events after boosting
      await loadAllEvents();
      await loadMyEvents();
      return response.data;
    } catch (err: any) {
      setError(err.response?.data?.message || err.message);
      throw err;
    } finally {
      setLoading(false);
    }
  };

  // Accept invitation
  const acceptInvitation = async (eventId: string, invitationId: string) => {
    setLoading(true);
    setError(null);
    try {
      const response = await eventService.acceptInvitation(eventId, invitationId);
      // Reload events after accepting invitation
      await loadReceivedInvitations();
      await loadParticipatingEvents();
      return response.data;
    } catch (err: any) {
      setError(err.response?.data?.message || err.message);
      throw err;
    } finally {
      setLoading(false);
    }
  };

  // Reject invitation
  const rejectInvitation = async (eventId: string, invitationId: string) => {
    setLoading(true);
    setError(null);
    try {
      const response = await eventService.rejectInvitation(eventId, invitationId);
      // Reload events after rejecting invitation
      await loadReceivedInvitations();
      return response.data;
    } catch (err: any) {
      setError(err.response?.data?.message || err.message);
      throw err;
    } finally {
      setLoading(false);
    }
  };

  // Load all data on mount
  useEffect(() => {
    loadAllEvents();
    loadMyEvents();
    loadParticipatingEvents();
    loadRequestedEvents();
    loadReceivedInvitations();
  }, []);

  return {
    // Data
    events,
    myEvents,
    participatingEvents,
    requestedEvents,
    receivedInvitations,
    loading,
    error,
    
    // Actions
    loadAllEvents,
    loadMyEvents,
    loadParticipatingEvents,
    loadRequestedEvents,
    loadReceivedInvitations,
    createEvent,
    joinEvent,
    cancelEvent,
    deleteEvent,
    boostEvent,
    acceptInvitation,
    rejectInvitation,
  };
};
