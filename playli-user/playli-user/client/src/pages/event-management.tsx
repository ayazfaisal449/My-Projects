
import { useState } from "react";
import { Header } from "@/components/header";
import { FriendsSidebar } from "@/components/friends-sidebar";
import { HeroSection } from "@/components/hero-section";
import { EventTabs } from "@/components/event-tabs";
import { YourEventsTable } from "@/components/ui/your-events-table";
import { AllEventsTable } from "@/components/ui/all-events-table";
import { RequestedEventsTable } from "@/components/ui/requested-events-table";
import { ReceivedInvitationsTable } from "@/components/ui/received-invitations-table";
import { BoostModal } from "@/components/boost-modal";
import { EventForm } from "@/components/event-form";
import { EventDetailModal } from "@/components/event-detail-modal";
import { RequestedEventDetailModal } from "@/components/requested-event-detail-modal";
import { UserRatingModal } from "@/components/user-rating-modal";
import { UserFeedbackModal } from "@/components/user-feedback-modal";
import { BoostConfirmationModal } from "@/components/boost-confirmation-modal";
import { PaymentMethodModal } from "@/components/payment-method-modal";
import { CancelEventModal } from "@/components/cancel-event-modal";
import { DeleteEventModal } from "@/components/delete-event-modal";
import { CancelReasonModal } from "@/components/cancel-reason-modal";
import { CancelSuccessModal } from "@/components/cancel-success-modal";
import { BoostPlansSection } from "@/components/boost-plans-section";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Card, CardContent } from "@/components/ui/card";
import { Search } from "lucide-react";
import { EventTab } from "@/lib/types";
import { yourEvents, allEvents } from "@/lib/data";
import { useEvents } from "@/hooks/useEvents";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";

interface EventManagementProps {
  onNotificationToggle?: () => void;
}

export default function EventManagement({
  onNotificationToggle,
}: EventManagementProps) {
  const [activeTab, setActiveTab] = useState<EventTab>("your-events");
  const [searchQuery, setSearchQuery] = useState("");
  const [isBoostModalOpen, setIsBoostModalOpen] = useState(false);
  const [isCreateEventFormOpen, setIsCreateEventFormOpen] = useState(false);
  const [selectedEventId, setSelectedEventId] = useState<string>();
  const [selectedEvent, setSelectedEvent] = useState<any>(null);
  
  // Use the events hook for API data
  const {
    events: apiEvents,
    myEvents: apiMyEvents,
    participatingEvents: apiParticipatingEvents,
    requestedEvents: apiRequestedEvents,
    receivedInvitations: apiReceivedInvitations,
    loading,
    error,
    createEvent,
    joinEvent,
    cancelEvent,
    deleteEvent,
    boostEvent,
    acceptInvitation,
    rejectInvitation,
  } = useEvents();
  const [isEventDetailOpen, setIsEventDetailOpen] = useState(false);
  const [isRequestedEventDetailOpen, setIsRequestedEventDetailOpen] =
    useState(false);
  const [selectedUser, setSelectedUser] = useState<any>(null);
  const [isUserRatingOpen, setIsUserRatingOpen] = useState(false);
  const [isUserFeedbackOpen, setIsUserFeedbackOpen] = useState(false);
  const [isBoostConfirmationOpen, setIsBoostConfirmationOpen] = useState(false);
  const [isPaymentMethodOpen, setIsPaymentMethodOpen] = useState(false);
  const [selectedPlan, setSelectedPlan] = useState<any>(null);
  const [isCancelEventOpen, setIsCancelEventOpen] = useState(false);
  const [isDeleteEventOpen, setIsDeleteEventOpen] = useState(false);
  const [isCancelReasonOpen, setIsCancelReasonOpen] = useState(false);
  const [isCancelSuccessOpen, setIsCancelSuccessOpen] = useState(false);
  const [eventToCancel, setEventToCancel] = useState<string>("");
  const [showBoostPlans, setShowBoostPlans] = useState(false);
  const [isMobileSidebarOpen, setIsMobileSidebarOpen] = useState(false);
  const [isFriendsSidebarOpen, setIsFriendsSidebarOpen] = useState(false);
  const [formData, setFormData] = useState({
    eventName: "",
    sportsTypes: [] as string[],
    requiredUsers: "",
    location: "",
    city: "",
    country: "",
    state: "",
    zipcode: "",
    ageRange: "",
    startDate: "",
    endDate: "",
    eventTime: "",
    gender: "",
    eventType: "",
    team: "",
    description: "",
  });

  const sportsOptions = [
    "Basketball",
    "Football",
    "Tennis",
    "Volleyball",
    "Cricket",
  ];

  const teams = ["City Park, Ljubljana", "City Park, Ljubljana"];
  const genders = ["City Park, Ljubljana", "City Park, Ljubljana"];
  const getEventsForTab = () => {
    switch (activeTab) {
      case "your-events":
        return apiMyEvents.length > 0 ? apiMyEvents : yourEvents;
      case "all-events":
        return apiEvents.length > 0 ? apiEvents : allEvents;
      case "requested-events":
        return apiRequestedEvents.length > 0 ? apiRequestedEvents : allEvents.filter((e) => e.alleventstatus === "Requested");
      case "received-invitation":
        return apiReceivedInvitations.length > 0 ? apiReceivedInvitations : allEvents.filter((e) => e.alleventstatus === "Pending");
      default:
        return apiMyEvents.length > 0 ? apiMyEvents : yourEvents;
    }
  };

  const filteredEvents = getEventsForTab().filter(
    (event) =>
      event.title.toLowerCase().includes(searchQuery.toLowerCase()) ||
      event.sport_type?.name.toLowerCase().includes(searchQuery.toLowerCase())
  );

  const getTabTitle = () => {
    switch (activeTab) {
      case "your-events":
        return "Your Events";
      case "all-events":
        return "All Events";
      case "requested-events":
        return "Requested Events";
      case "received-invitation":
        return "Received Invitation";
      default:
        return "Your Events";
    }
  };
  const heroData = {
    date: "",
    title: "",
    subtitle: "Event Management",
    backgroundImage:
      "https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&h=400",
  };
  const handleDeleteEvent = (eventId: string) => {
    console.log("Delete event:", eventId);
  };

  const handleViewEvent = (eventId: string) => {
    const event = getEventsForTab().find((e) => e.id === eventId);
    if (event) {
      setSelectedEvent(event);
      if (activeTab === "requested-events") {
        setIsRequestedEventDetailOpen(true);
      } else {
        setIsEventDetailOpen(true);
      }
    }
  };

  const handleCancelEvent = (eventId: string) => {
    handleCancelEventRequest(eventId);
  };

  const handleChatEvent = (eventId: string) => {
    console.log("Chat event:", eventId);
  };

  const handleBoostEvent = (eventId: string) => {
    setSelectedEventId(eventId);
    setIsBoostModalOpen(true);
  };

  const handleBoostSubmit = async (boostData: any) => {
    if (!selectedEventId) return;
    
    try {
      await boostEvent(selectedEventId, boostData);
      setIsBoostModalOpen(false);
      console.log("Event boosted successfully!");
    } catch (error) {
      console.error("Failed to boost event:", error);
    }
  };

  const handleCreateEvent = async (eventData: any) => {
    try {
      await createEvent(eventData);
      setIsCreateEventFormOpen(false);
      // Show success message or notification
      console.log("Event created successfully!");
    } catch (error) {
      console.error("Failed to create event:", error);
      // Error is already handled by the hook
    }
  };

  const handleUserClick = (user: any) => {
    setSelectedUser(user);
    setIsUserRatingOpen(true);
  };

  const handleRatingNext = (user: any) => {
    setIsUserFeedbackOpen(true);
  };

  const handleBoostRequest = () => {
    setIsCreateEventFormOpen(false);
    setIsBoostConfirmationOpen(true);
  };

  const handleBoostConfirmYes = () => {
    setIsBoostConfirmationOpen(false);
    setActiveTab("your-events");
    setShowBoostPlans(true);
  };

  const handleBoostConfirmNo = () => {
    setIsBoostConfirmationOpen(false);
    console.log("Creating event without boost");
  };

  const handlePlanSelect = (plan: any) => {
    setSelectedPlan(plan);
    setShowBoostPlans(false);
    setIsPaymentMethodOpen(true);
  };

  const handlePaymentComplete = () => {
    setIsPaymentMethodOpen(false);
    console.log("Payment completed for plan:", selectedPlan);
  };

  const handleCancelEventRequest = (eventId: string) => {
    setEventToCancel(eventId);
    setIsCancelEventOpen(true);
  };

  const handleCancelConfirmYes = () => {
    setIsCancelEventOpen(false);
    setIsCancelReasonOpen(true);
  };

  const handleCancelConfirmNo = () => {
    setIsCancelEventOpen(false);
    setEventToCancel("");
  };

  const handleDeleteEventRequest = (eventId: string) => {
    setEventToCancel(eventId);
    setIsDeleteEventOpen(true);
  };

  const handleDeleteConfirm = async () => {
    if (!eventToCancel) return;
    
    try {
      await deleteEvent(eventToCancel);
      setIsDeleteEventOpen(false);
      setEventToCancel("");
      console.log("Event deleted successfully!");
    } catch (error) {
      console.error("Failed to delete event:", error);
    }
  };

  const handleCancelReasonSubmit = async (reason: string) => {
    if (!eventToCancel) return;
    
    try {
      await cancelEvent(eventToCancel);
      setIsCancelReasonOpen(false);
      setIsCancelSuccessOpen(true);
      console.log("Event cancelled successfully!");
    } catch (error) {
      console.error("Failed to cancel event:", error);
    }
  };

  const handleCancelSuccess = () => {
    setIsCancelSuccessOpen(false);
    setEventToCancel("");
  };

  const handleAccept = async (invitationId: string) => {
    try {
      // For invitations, we need both eventId and invitationId
      // Assuming the invitationId contains the eventId or we can get it from the invitation data
      await acceptInvitation(invitationId, invitationId); // This might need adjustment based on your API
      console.log("Invitation accepted successfully!");
    } catch (error) {
      console.error("Failed to accept invitation:", error);
    }
  };

  const handleReject = async (invitationId: string) => {
    try {
      // For invitations, we need both eventId and invitationId
      await rejectInvitation(invitationId, invitationId); // This might need adjustment based on your API
      console.log("Invitation rejected successfully!");
    } catch (error) {
      console.error("Failed to reject invitation:", error);
    }
  };

  return (
    <div className="min-h-screen bg-playli-primary-dark pb-16 md:pb-0">
      {/* Loading State */}
      {loading && (
        <div className="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
          <div className="bg-white p-6 rounded-lg">
            <div className="flex items-center space-x-3">
              <div className="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
              <span>Loading events...</span>
            </div>
          </div>
        </div>
      )}

      {/* Error State */}
      {error && (
        <div className="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4 mx-4">
          <strong>Error:</strong> {error}
        </div>
      )}

      <Header
        onMobileMenuToggle={() => setIsMobileSidebarOpen(!isMobileSidebarOpen)}
        onFriendsToggle={() => setIsFriendsSidebarOpen(!isFriendsSidebarOpen)}
        showFriendsToggle={true}
      />

      <FriendsSidebar
        isOpen={isFriendsSidebarOpen}
        onClose={() => setIsFriendsSidebarOpen(false)}
        isMobile={true}
      />

      <div className="flex flex-col lg:flex-row">
        <div className="hidden lg:block">
          <FriendsSidebar />
        </div>

        <main className="flex-1 overflow-auto bg-playli-primary ">
          <div
            className="relative h-48 bg-cover bg-center mb-6 m-3 rounded-lg"
            style={{ backgroundImage: `url(${heroData.backgroundImage})` }}
          >
            <div className="absolute inset-0 bg-gradient-to-r from-black/60 to-black/30 rounded-lg" />
            <div className="relative z-10 p-6 flex flex-col justify-center h-full">
              <div>
                {/* <div className="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1 text-sm font-medium mb-3 inline-block text-white font-poppins">
                  {heroData.date}
                </div> */}

                <h1 className="text-2xl font-bold text-white font-poppins mb-1">
                  {heroData.title}
                </h1>
                <p className="text-lg text-white/90 font-poppins">
                  {heroData.subtitle}
                </p>
              </div>
            </div>
          </div>
          <EventTabs activeTab={activeTab} onTabChange={setActiveTab} />
          <div className="card bg-playli-primary-dark  p-3 m-3 rounded-lg ">
            <div className="">
              {!isCreateEventFormOpen && !showBoostPlans && (
                <Card className="bg-playli-primary-dark   p-3 m-3 rounded-lg">
                  <CardContent className="p-0">
                    {activeTab === "your-events" && (
                      <>
                        <div className="mb-3 flex justify-between flex-wrap items-center">
                          <h2 className="text-xl font-semibold text-white font-poppins">
                            {getTabTitle()}
                          </h2>
                          <div className="flex items-center flex-wrap space-x-4 space-y-2">
                            <div className="relative">
                              <Input
                                type="text"
                                placeholder="Search here..."
                                value={searchQuery}
                                onChange={(e) => setSearchQuery(e.target.value)}
                                className="bg-playli-primary-dark border border-gray-600 rounded-lg px-4 mt-2 py-2 pl-10 text-sm focus:border-playli-accent focus:outline-none w-64 text-white placeholder:text-playli-secondary"
                              />
                              <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-playli-secondary h-4 w-4" />
                            </div>
                            <Button
                              className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary font-sm px-6 py-2 rounded-lg transition-colors font-poppins"
                              onClick={() => setIsCreateEventFormOpen(true)}
                            >
                              Create Event
                            </Button>
                          </div>
                        </div>
                        <YourEventsTable
                          events={filteredEvents}
                          onDeleteEvent={handleDeleteEvent}
                          onViewEvent={handleViewEvent}
                          onCancelEvent={handleCancelEvent}
                          onBoostEvent={handleBoostEvent}
                        />
                      </>
                    )}
                    {activeTab === "all-events" && (
                      <>
                        <div className="mb-3 flex justify-between flex-wrap items-center">
                          <h2 className="text-xl font-semibold text-white font-poppins">
                            {getTabTitle()}
                          </h2>
                          <div className="flex items-center flex-wrap space-x-4 space-y-2">
                            <div className="relative">
                              <Input
                                type="text"
                                placeholder="Search here..."
                                value={searchQuery}
                                onChange={(e) => setSearchQuery(e.target.value)}
                                className="bg-playli-primary-dark border border-gray-600 rounded-lg px-4 mt-2 py-2 pl-10 text-sm focus:border-playli-accent focus:outline-none w-64 text-white placeholder:text-playli-secondary"
                              />
                              <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-playli-secondary h-4 w-4" />
                            </div>
                            <div>
                              <Select
                                value={formData.gender}
                                onValueChange={(value) =>
                                  setFormData((prev) => ({
                                    ...prev,
                                    gender: value,
                                  }))
                                }
                              >
                                <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                                  <SelectValue placeholder="Sport Type" />
                                </SelectTrigger>
                                <SelectContent className="bg-playli-primary-dark border-gray-600">
                                  {sportsOptions.map((sport) => (
                                    <SelectItem
                                      key={sport}
                                      value={sport}
                                      className="text-white"
                                    >
                                      {sport}
                                    </SelectItem>
                                  ))}
                                </SelectContent>
                              </Select>
                            </div>
                            <div>
                              <Select
                                value={formData.gender}
                                onValueChange={(value) =>
                                  setFormData((prev) => ({
                                    ...prev,
                                    gender: value,
                                  }))
                                }
                              >
                                <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                                  <SelectValue placeholder="Location" />
                                </SelectTrigger>
                                <SelectContent className="bg-playli-primary-dark border-gray-600">
                                  {teams.map((teams) => (
                                    <SelectItem
                                      key={teams}
                                      value={teams}
                                      className="text-white"
                                    >
                                      {teams}
                                    </SelectItem>
                                  ))}
                                </SelectContent>
                              </Select>
                            </div>
                          </div>
                        </div>
                        <AllEventsTable
                          events={filteredEvents}
                          onViewEvent={handleViewEvent}
                          onChatEvent={handleChatEvent}
                        />
                      </>
                    )}
                    {activeTab === "requested-events" && (
                      <>
                        <div className="mb-3 flex justify-between flex-wrap items-center">
                          <h2 className="text-xl font-semibold text-white font-poppins">
                            {getTabTitle()}
                          </h2>
                          <div className="flex items-center flex-wrap space-x-4 space-y-2">
                            <div className="relative">
                              <Input
                                type="text"
                                placeholder="Search here..."
                                value={searchQuery}
                                onChange={(e) => setSearchQuery(e.target.value)}
                                className="bg-playli-primary-dark border border-gray-600 rounded-lg mt-2 px-4 py-2 pl-10 text-sm focus:border-playli-accent focus:outline-none w-64 text-white placeholder:text-playli-secondary"
                              />
                              <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-playli-secondary h-4 w-4" />
                            </div>
                            <div>
                              <Select
                                value={formData.gender}
                                onValueChange={(value) =>
                                  setFormData((prev) => ({
                                    ...prev,
                                    gender: value,
                                  }))
                                }
                              >
                                <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                                  <SelectValue placeholder="Sport Type" />
                                </SelectTrigger>
                                <SelectContent className="bg-playli-primary-dark border-gray-600">
                                  {sportsOptions.map((sport) => (
                                    <SelectItem
                                      key={sport}
                                      value={sport}
                                      className="text-white"
                                    >
                                      {sport}
                                    </SelectItem>
                                  ))}
                                </SelectContent>
                              </Select>
                            </div>
                            <div>
                              <Select
                                value={formData.gender}
                                onValueChange={(value) =>
                                  setFormData((prev) => ({
                                    ...prev,
                                    gender: value,
                                  }))
                                }
                              >
                                <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                                  <SelectValue placeholder="Location" />
                                </SelectTrigger>
                                <SelectContent className="bg-playli-primary-dark border-gray-600">
                                  {genders.map((gender) => (
                                    <SelectItem
                                      key={gender}
                                      value={gender}
                                      className="text-white"
                                    >
                                      {gender}
                                    </SelectItem>
                                  ))}
                                </SelectContent>
                              </Select>
                            </div>
                          </div>
                        </div>
                        <RequestedEventsTable
                          events={filteredEvents as any}
                          onViewEvent={handleViewEvent}
                        />
                      </>
                    )}
                    {activeTab === "received-invitation" && (
                      <>
                        <div className="mb-3 flex justify-between flex-wrap items-center">
                          <h2 className="text-xl font-semibold text-white font-poppins">
                            {getTabTitle()}
                          </h2>
                          <div className="flex items-center flex-wrap space-x-4 space-y-2">
                            <div className="relative">
                              <Input
                                type="text"
                                placeholder="Search here..."
                                value={searchQuery}
                                onChange={(e) => setSearchQuery(e.target.value)}
                                className="bg-playli-primary-dark border border-gray-600 rounded-lg mt-2 px-4 py-2 pl-10 text-sm focus:border-playli-accent focus:outline-none w-64 text-white placeholder:text-playli-secondary"
                              />
                              <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-playli-secondary h-4 w-4" />
                            </div>

                            <div>
                              <Select
                                value={formData.gender}
                                onValueChange={(value) =>
                                  setFormData((prev) => ({
                                    ...prev,
                                    gender: value,
                                  }))
                                }
                              >
                                <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                                  <SelectValue placeholder="Sport Type" />
                                </SelectTrigger>
                                <SelectContent className="bg-playli-primary-dark border-gray-600">
                                  {sportsOptions.map((sport) => (
                                    <SelectItem
                                      key={sport}
                                      value={sport}
                                      className="text-white"
                                    >
                                      {sport}
                                    </SelectItem>
                                  ))}
                                </SelectContent>
                              </Select>
                            </div>
                            <div>
                              <Select
                                value={formData.gender}
                                onValueChange={(value) =>
                                  setFormData((prev) => ({
                                    ...prev,
                                    gender: value,
                                  }))
                                }
                              >
                                <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                                  <SelectValue placeholder="Location" />
                                </SelectTrigger>
                                <SelectContent className="bg-playli-primary-dark border-gray-600">
                                  {teams.map((teams) => (
                                    <SelectItem
                                      key={teams}
                                      value={teams}
                                      className="text-white"
                                    >
                                      {teams}
                                    </SelectItem>
                                  ))}
                                </SelectContent>
                              </Select>
                            </div>
                          </div>
                        </div>
                        <ReceivedInvitationsTable
                          invitations={filteredEvents as any}
                          onAccept={handleAccept}
                          onReject={handleReject}
                        />
                      </>
                    )}
                  </CardContent>
                </Card>
              )}

              {!isCreateEventFormOpen &&
                showBoostPlans &&
                activeTab === "your-events" && (
                  <BoostPlansSection onPlanSelect={handlePlanSelect} />
                )}

              {isCreateEventFormOpen && (
                <div className="mt-6">
                  <EventForm
                    isOpen={isCreateEventFormOpen}
                    onClose={() => setIsCreateEventFormOpen(false)}
                    onCreateEvent={handleCreateEvent}
                    onBoostRequest={handleBoostRequest}
                  />
                </div>
              )}
            </div>
          </div>
        </main>
      </div>

      <BoostModal
        isOpen={isBoostModalOpen}
        onClose={() => setIsBoostModalOpen(false)}
        eventId={selectedEventId}
        onPlanSelect={handleBoostSubmit}
      />
      <EventDetailModal
  isOpen={isEventDetailOpen}
  onClose={() => setIsEventDetailOpen(false)}
  event={selectedEvent}
  onEventCompleted={(user) => {
    setIsEventDetailOpen(false);
    setSelectedUser(user);
    setIsUserRatingOpen(true);
  }}
/>

<UserRatingModal
  isOpen={isUserRatingOpen}
  onClose={() => setIsUserRatingOpen(false)}
  user={selectedUser}
  eventId={selectedEvent?.id}
  onNext={handleRatingNext}
/>

      {/* <EventDetailModal
        isOpen={isEventDetailOpen}
        onClose={() => setIsEventDetailOpen(false)}
        event={selectedEvent}
      /> */}
      <RequestedEventDetailModal
        isOpen={isRequestedEventDetailOpen}
        onClose={() => setIsRequestedEventDetailOpen(false)}
        event={selectedEvent}
        onUserClick={handleUserClick}
      />
      {/* <UserRatingModal
        isOpen={isUserRatingOpen}
        onClose={() => setIsUserRatingOpen(false)}
        user={selectedUser}
        eventId={selectedEvent?.id}
        onNext={handleRatingNext}
      /> */}
      <UserFeedbackModal
        isOpen={isUserFeedbackOpen}
        onClose={() => setIsUserFeedbackOpen(false)}
        user={selectedUser}
        eventId={selectedEvent?.id}
      />
      <BoostConfirmationModal
        isOpen={isBoostConfirmationOpen}
        onClose={() => setIsBoostConfirmationOpen(false)}
        onYes={handleBoostConfirmYes}
        onNo={handleBoostConfirmNo}
      />
      <PaymentMethodModal
        isOpen={isPaymentMethodOpen}
        onClose={() => setIsPaymentMethodOpen(false)}
        onPaymentComplete={handlePaymentComplete}
        selectedPlan={selectedPlan}
      />
      <DeleteEventModal
        isOpen={isDeleteEventOpen}
        onClose={() => setIsDeleteEventOpen(false)}
      />
      <CancelEventModal
        isOpen={isCancelEventOpen}
        onClose={() => setIsCancelEventOpen(false)}
        onYes={handleCancelConfirmYes}
        onNo={handleCancelConfirmNo}
      />
      <CancelReasonModal
        isOpen={isCancelReasonOpen}
        onClose={() => setIsCancelReasonOpen(false)}
        onSubmit={handleCancelReasonSubmit}
      />
      <CancelSuccessModal
        isOpen={isCancelSuccessOpen}
        onClose={() => setIsCancelSuccessOpen(false)}
        onContinue={handleCancelSuccess}
      />
    </div>
  );
}
