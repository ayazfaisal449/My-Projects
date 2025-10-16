import { useState, useEffect } from "react";
import { Header } from "@/components/header";
import { FriendsSidebar } from "@/components/friends-sidebar";
import { Button } from "@/components/ui/button";
import { useAuth } from "@/contexts/AuthContext";
import { useEvents } from "@/hooks/useEvents";
import { eventService } from "@/lib/services";

import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import { Card, CardContent } from "@/components/ui/card";
import { RequestedEventDetailModal } from "@/components/requested-event-detail-modal";
import { Badge } from "@/components/ui/badge";
import ball from "../assets/balls.png";
import { Input } from "@/components/ui/input";
import {
  BarChart,
  Bar,
  LineChart,
  Line,
  XAxis,
  YAxis,
  CartesianGrid,
  ResponsiveContainer,
  Legend,
  ComposedChart,
} from "recharts";
import { EventDetailModal } from "@/components/event-detail-modal";
import { Link } from "wouter";
interface ChatProps {
  onNotificationToggle?: () => void;
}
type Props = {
  events: Event[];
  onViewEvent: (id: string) => void;
  onChatEvent: (id: string) => void;
};
type EventType = {
  name: string;
  organizer: string;
  date: string;
  status: string;
  status_plan: string;
  avatar: string;
};

export default function Dashboard({ onNotificationToggle }: ChatProps) {
  const { user } = useAuth();
  const { events, myEvents, loading: eventsLoading } = useEvents();
  const [isMobileSidebarOpen, setIsMobileSidebarOpen] = useState(false);
  const [isFriendsSidebarOpen, setIsFriendsSidebarOpen] = useState(false);
  const [isEventDetailOpen, setIsEventDetailOpen] = useState(false);
  const [selectedEvent, setSelectedEvent] = useState<EventType | null>(null);
  const [topEvents, setTopEvents] = useState<any[]>([]);
  const [recentEvents, setRecentEvents] = useState<any[]>([]);
  const [loading, setLoading] = useState(false);

  // Load dashboard data
  useEffect(() => {
    const loadDashboardData = async () => {
      setLoading(true);
      try {
        // Load all events and filter for dashboard
        const allEventsResponse = await eventService.getAllEvents();
        const allEvents = allEventsResponse.data || [];
        
        // Filter for top events (boosted events or events with high participant count)
        const topEventsFiltered = allEvents
          .filter((event: any) => event.boost_plan || event.current_participants > 5)
          .slice(0, 6);
        setTopEvents(topEventsFiltered);

        // Filter for recent events (created in last 7 days)
        const recentEventsFiltered = allEvents
          .filter((event: any) => {
            const eventDate = new Date(event.created_at);
            const weekAgo = new Date();
            weekAgo.setDate(weekAgo.getDate() - 7);
            return eventDate > weekAgo;
          })
          .slice(0, 4);
        setRecentEvents(recentEventsFiltered);
      } catch (error) {
        console.error('Failed to load dashboard data:', error);
      } finally {
        setLoading(false);
      }
    };

    loadDashboardData();
  }, []);

  const sportsImages = [
    "https://images.unsplash.com/photo-1574680096145-d05b474e2155?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    "https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    "https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    "https://images.unsplash.com/photo-1551698618-1dfe5d97d256?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    "https://images.unsplash.com/photo-1574680096145-d05b474e2155?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    "https://images.unsplash.com/photo-1574680096145-d05b474e2155?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    "https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
  ];

  const statsCards = [
    { label: "Total Events", value: "60", color: "text-pink-400" },
    { label: "Completed Events", value: "40", color: "text-blue-400" },
    { label: "Total Teams", value: "20", color: "text-orange-400" },
    { label: "Total Matches", value: "20", color: "text-purple-400" },
  ];

  const teams = [
    {
      name: "Football Team",
      organizer: "Henry Holland",
      date: "21/05/2025",
      status: "Pending",
      avatar:
        "https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    },
    {
      name: "Hockey Team",
      organizer: "Steve Ross",
      date: "21/05/2025",
      status: "Pending",
      avatar:
        "https://images.unsplash.com/photo-1574680096145-d05b474e2155?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    },
    {
      name: "Basketball Team",
      organizer: "Henry Holland",
      date: "21/05/2025",
      status: "Joined",
      avatar:
        "https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    },
    {
      name: "Football Team",
      organizer: "Henry Holland",
      date: "21/05/2025",
      status: "Want to join",
      avatar:
        "https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    },
    {
      name: "Hockey Team",
      organizer: "Steve Ross",
      date: "21/05/2025",
      status: "Pending",
      avatar:
        "https://images.unsplash.com/photo-1574680096145-d05b474e2155?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    },
    {
      name: "Basketball Team",
      organizer: "Henry Holland",
      date: "21/05/2025",
      status: "Joined",
      avatar:
        "https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=200&h=120",
    },
  ];
  const wanttojoins = [
    {
      name: "Football Team",
      organizer: "City Park, Ljubljana",
      date: "21/05/2025",
      status: "Want to join",
      status_plan: "Light Plan",
      isBoosted: true,
      avatar:
        "https://img.freepik.com/free-photo/soccer-ball-field_53876-101889.jpg?w=740",
    },
    {
      name: "Hockey Team",
      organizer: "Steve Ross",
      date: "21/05/2025",
      status: "Want to join",
      status_plan: "Standard Plan",
      isBoosted: true,
      avatar:
        "https://img.freepik.com/free-photo/ice-hockey-player-action-outdoors_23-2151009854.jpg?w=740",
    },
    {
      name: "Basketball Team",
      organizer: "City Park, Ljubljana",
      date: "21/05/2025",
      status: "Want to join",
      status_plan: "Pro Plan",
      isBoosted: true,
      avatar:
        "https://img.freepik.com/free-photo/basketball-ball-arena_1232-2484.jpg?w=740",
    },
    {
      name: "Football Team",
      organizer: "City Park, Ljubljana",
      date: "21/05/2025",
      status: "Want to join",
      status_plan: "Light Plan",
      isBoosted: true,
      avatar:
        "https://img.freepik.com/free-photo/soccer-ball-field_53876-101889.jpg?w=740",
    },
    {
      name: "Hockey Team",
      organizer: "Steve Ross",
      date: "21/05/2025",
      status: "Want to join",
      status_plan: "Standard Plan",
      isBoosted: true,
      avatar:
        "https://img.freepik.com/free-photo/ice-hockey-player-action-outdoors_23-2151009854.jpg?w=740",
    },
    {
      name: "Basketball Team",
      organizer: "City Park, Ljubljana",
      date: "21/05/2025",
      status: "Want to join",
      status_plan: "Pro Plan",
      isBoosted: true,
      avatar:
        "https://img.freepik.com/free-photo/basketball-ball-arena_1232-2484.jpg?w=740",
    },
  ];

  const getStatusColor = (status: string) => {
    switch (status) {
      case "Pending":
        return "border-blue-500 text-white-500";
      case "Want to join":
        return "border-yellow-500 text-white-500";
      case "Joined":
        return "bg-green-500 text-white-500";
      default:
        return "border-gray-500 text-gray-500";
    }
  };
  const getStatusPlanColor = (status_plan: string) => {
    switch (status_plan) {
      case "Light Plan":
        return "text-blue-500 ";
      case "Standard Plan":
        return "text-yellow-500 ";
      case "Pro Plan":
        return "text-green-500 ";
      default:
        return "text-gray-500 text-gray-500";
    }
  };
  const analyticsData = [
    { name: "Jan", teams: 65, percentage: 40 },
    { name: "Feb", teams: 80, percentage: 45 },
    { name: "Mar", teams: 55, percentage: 35 },
    { name: "Apr", teams: 68, percentage: 50 },
    { name: "May", teams: 85, percentage: 60 },
    { name: "Jun", teams: 90, percentage: 55 },
    { name: "Jul", teams: 75, percentage: 70 },
    { name: "Aug", teams: 60, percentage: 65 },
    { name: "Sep", teams: 70, percentage: 45 },
    { name: "Oct", teams: 85, percentage: 40 },
    { name: "Nov", teams: 65, percentage: 35 },
    { name: "Dec", teams: 60, percentage: 30 },
  ];

  return (
    <div className="min-h-screen bg-playli-primary-dark pb-16 md:pb-0">
      <Header
        onMobileMenuToggle={() => setIsMobileSidebarOpen(!isMobileSidebarOpen)}
        onFriendsToggle={() => setIsFriendsSidebarOpen(!isFriendsSidebarOpen)}
        showFriendsToggle={true}
      />

      {/* Mobile Friends Sidebar */}
      <FriendsSidebar
        isOpen={isFriendsSidebarOpen}
        onClose={() => setIsFriendsSidebarOpen(false)}
        isMobile={true}
      />

      <div className="flex flex-col lg:flex-row">
        {/* Desktop Friends Sidebar - Hidden on mobile, shown on desktop */}
        <div className="hidden lg:block">
          <FriendsSidebar />
        </div>

        {/* Main Content */}
        <div className="flex-1 p-4 overflow-auto bg-playli-primary">
          {/* Welcome Message */}
          <div className="mb-6">
            <h1 className="text-2xl font-bold text-white mb-2">
              Welcome back, {user?.name || 'User'}! 👋
            </h1>
            <p className="text-gray-400">
              Here's what's happening with your events and teams today.
            </p>
          </div>

          {/* Loading State */}
          {loading && (
            <div className="mb-6 p-4 bg-playli-primary-dark rounded-lg">
              <div className="flex items-center space-x-3">
                <div className="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
                <span className="text-white">Loading dashboard data...</span>
              </div>
            </div>
          )}
          
          {/* Sports Gallery */}
          {/* <div className="grid grid-cols-3 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-9 gap-2 mb-3">
            {sportsImages.map((image, index) => (
              <div
                key={index}
                className="aspect-square bg-playli-primary-dark rounded-lg overflow-hidden border border-gray-700"
              >
                <img
                  src={image}
                  alt={`Sport ${index + 1}`}
                  className="w-full h-full object-cover"
                />
              </div>
            ))}
          </div> */}
          <div className="w-full lg:w-100 bg-playli-primary-dark lg:border-l border-gray-700 p-4   lg:block">
            <div className="mb-4 card rounded-lg">
              <div className="flex justify-end  mb-3  ">
               
                <Link href="/event-management">
                  {" "}
                  <Button className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary font-sm px-6 py-2 rounded-lg transition-colors font-poppins">
                    Create Event
                  </Button>
                </Link>
              </div>

              {/* <p className="text-xs text-playli-secondary mb-4 font-poppins">
                Events Near You
              </p> */}

              <div className="space-y-3 mb-4">
                <Select>
                  <SelectTrigger className="w-full bg-playli-primary-dark border-gray-600 text-white">
                    <SelectValue placeholder="Sports Type" />
                  </SelectTrigger>
                  <SelectContent className="bg-playli-primary-dark border-gray-600">
                    <SelectItem value="football" className="text-white">
                      Football
                    </SelectItem>
                    <SelectItem value="basketball" className="text-white">
                      Basketball
                    </SelectItem>
                    <SelectItem value="hockey" className="text-white">
                      Hockey
                    </SelectItem>
                  </SelectContent>
                </Select>

                <Select>
                  <SelectTrigger className="w-full bg-playli-primary-dark border-gray-600 text-white">
                    <SelectValue placeholder="Location" />
                  </SelectTrigger>
                  <SelectContent className="bg-playli-primary-dark border-gray-600">
                    <SelectItem value="new-york" className="text-white">
                      New York
                    </SelectItem>
                    <SelectItem value="los-angeles" className="text-white">
                      Los Angeles
                    </SelectItem>
                    <SelectItem value="chicago" className="text-white">
                      Chicago
                    </SelectItem>
                  </SelectContent>
                </Select>

                <div className="grid grid-cols-2 gap-2">
                  <Select>
                    <SelectTrigger className="bg-playli-primary-dark border-gray-600 text-white">
                      <SelectValue placeholder="Gender" />
                    </SelectTrigger>
                    <SelectContent className="bg-playli-primary-dark border-gray-600">
                      <SelectItem value="male" className="text-white">
                        Male
                      </SelectItem>
                      <SelectItem value="female" className="text-white">
                        Female
                      </SelectItem>
                      <SelectItem value="mixed" className="text-white">
                        Mixed
                      </SelectItem>
                    </SelectContent>
                  </Select>
                  <Input
                    type="text"
                    className="bg-playli-primary-dark border-gray-600 text-white placeholder-gray-400"
                    placeholder="Date"
                  />
                </div>
              </div>
            </div>
          </div>
          <div className=" hidden md:block ">
             <h4 className="text-lg mt-3 font-semibold text-white font-poppins">
                  Top Events Near You
                </h4>
            <div className="grid grid-cols-2 gap-2">
              
              {wanttojoins.map((wanttojoin, index) => (
                <div className="card ">
                  <div
                    key={index}
                    className="flex flex-col flex-wrap sm:flex-row sm:items-center sm:justify-between gap-3 p-3 bg-playli-primary-dark rounded-lg"
                  >
                    {/* Avatar + Name + Organizer */}
                    <div className="flex items-center gap-3 w-full flex-wrap sm:w-auto">
                      <img
                        src={wanttojoin.avatar}
                        alt={wanttojoin.name}
                        className="w-20 h-20 object-cover rounded-lg "
                      />

                      <div>
                         <h4 className="text-base font-semibold leading-snug">
                    {wanttojoin.name}
                  </h4>
                        <p className="text-xs text-playli-secondary my-1 font-poppins">
                          {wanttojoin.organizer}
                        </p>

                        <Badge  onClick={() => {
                          setSelectedEvent(wanttojoin);
                          setIsEventDetailOpen(true);
                        }}
                          className={`text-xs px-2 py-1 rounded-md bg-transparent border ${getStatusColor(
                            wanttojoin.status
                          )}` }
                        >
                          {wanttojoin.status}
                        </Badge>
                      </div>
                    </div>

                    {/* Right section: status_plan badge + date */}
                    <div className="flex flex-col items-start sm:items-end gap-2 w-full sm:w-auto">
                      {/* <Badge
                        className={`text-xs rounded-md bg-transparent border ${getStatusPlanColor(
                          wanttojoin.status_plan
                        )}`}
                        onClick={() => {
                          setSelectedEvent(wanttojoin);
                          setIsEventDetailOpen(true);
                        }}
                      >
                        {wanttojoin.status_plan}
                      </Badge> */}
                      <div className="relative flex justify-end  mb-5 ">
                        {wanttojoin.isBoosted && (
                          <div className="absolute bg-orange-500 text-white text-[10px] font-bold px-1 py-0.5 rounded-br-sm ">
                            BOOSTED
                          </div>
                        )}
                      </div>
                      <p className="text-xs text-playli-secondary font-poppins">
                        {wanttojoin.date}
                      </p>
                    </div>
                  </div>
                </div>
              ))}
            </div>
             <div className="mb-4">
            <h4 className="text-lg mt-2 font-semibold text-white font-poppins">
              Other Events
            </h4>

          <div className="grid grid-cols-2 gap-2">
              {teams.map((team, index) => (
                <div
                  key={index}
                  className="flex flex-wrap items-center space-x-3 p-3 bg-playli-primary-dark rounded-lg"
                >
                  <img
                    src={team.avatar}
                    alt={team.organizer}
                    className="w-12 h-12 rounded-lg"
                  />
                  <div className="flex-1">
                    <h4 className="text-sm font-medium text-white font-poppins">
                      {team.name}
                    </h4>
                    <p className="text-xs text-playli-secondary font-poppins">
                      {team.organizer}
                    </p>

                    <Badge
                      className={`text-xs px-2 py-1 w-100 rounded-md bg-transparent border ${getStatusColor(
                        team.status
                      )}`}
                    >
                      {team.status}
                    </Badge>
                  </div>
                  <p className="text-xs text-playli-secondary font-poppins">
                    {team.date}
                  </p>
                </div>
              ))}
            </div>
          </div>  
           
        
         
          </div>

          {/* Recent Events Section */}
          {recentEvents.length > 0 && (
            <div className="mb-6">
              <h4 className="text-lg mb-4 font-semibold text-white font-poppins">
                Recent Events
              </h4>
              <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                {recentEvents.map((event, index) => (
                  <div
                    key={index}
                    className="bg-playli-primary-dark rounded-xl p-4 shadow-md text-white"
                  >
                    <div className="flex items-center space-x-3">
                      <img
                        src={event.image || '/default-event.jpg'}
                        alt={event.title}
                        className="w-16 h-16 object-cover rounded-lg"
                      />
                      <div className="flex-1">
                        <h5 className="font-semibold text-sm mb-1">
                          {event.title}
                        </h5>
                        <p className="text-xs text-gray-400 mb-1">
                          {event.organizer?.name || 'Unknown Organizer'}
                        </p>
                        <p className="text-xs text-gray-400">
                          {new Date(event.date).toLocaleDateString()}
                        </p>
                      </div>
                    </div>
                  </div>
                ))}
              </div>
            </div>
          )}

          <div className="md:hidden space-y-4">
             <h4 className="text-lg mt-3 font-semibold text-white font-poppins">
                  Top Events Near You
                </h4>
            <div className="grid grid-cols-2 sm:grid-cols-2 gap-4">
              {(topEvents.length > 0 ? topEvents : wanttojoins).map((event, index) => (
                <div
                  key={index}
                  className="bg-playli-primary-dark rounded-xl p-3 shadow-md text-white flex flex-col"
                >
                  {/* Image with badge */}
                  {/* Image with Boosted Badge */}
                  <div className="relative ">
                    {event.isBoosted && (
                      <div className="absolute top-0 left-0 bg-orange-500 text-white text-[10px] font-bold px-1 py-0.5  m-4 rounded-br-sm z-10">
                        BOOSTED
                      </div>
                    )}
                    <img
                      src={event.image || event.avatar || '/default-event.jpg'}
                      alt={event.title || event.name}
                      className="w-100 h-100  mb-3 object-cover rounded-lg"
                    />
                  </div>

                  {/* Name and location */}
                  <h4 className="text-base font-semibold leading-snug">
                    {event.title || event.name}
                  </h4>
                  {/* <div className="relative flex justify-end  ">
                    {event.isBoosted && (
                      <div className="absolute bg-orange-500 text-white text-[10px] font-bold px-1 py-0.5 rounded-br-sm ">
                        BOOSTED
                      </div>
                    )}
              </div> */}
                   
                  <p className="text-sm text-gray-400">{event.organizer}</p>

                  {/* Join Button + Date */}
                  <div className="flex justify-between flex-wrap items-center mt-2">
                    <button
                      onClick={() => {
                        setSelectedEvent(event);
                        setIsEventDetailOpen(true);
                      }}
                      className="border border-yellow-400 mb-2 text-yellow-400 rounded-md px-3 py-1 text-xs font-semibold hover:bg-yellow-400 hover:text-black transition"
                    >
                      Want to join
                    </button>
                    <span className="text-xs text-gray-400">{event.date}</span>
                  </div>
                </div>
              ))}
            </div>
            
          </div>
        </div>

        {/* Right Sidebar - Search Events */}
        <div className="w-full lg:w-80  bg-playli-primary lg:border-l border-gray-700 p-2 md:hidden space-y-4">
         
           <h4 className="text-lg mt-2 font-semibold px-3 text-white font-poppins">
              Other Events
            </h4>

            <div className="space-y-3">
              {/* <Select>
                <SelectTrigger className="w-full bg-playli-primary-dark border-gray-600 text-white">
                  <SelectValue placeholder="Sports Type" />
                </SelectTrigger>
                <SelectContent className="bg-playli-primary-dark border-gray-600">
                  <SelectItem value="football" className="text-white">
                    Football
                  </SelectItem>
                  <SelectItem value="basketball" className="text-white">
                    Basketball
                  </SelectItem>
                  <SelectItem value="hockey" className="text-white">
                    Hockey
                  </SelectItem>
                </SelectContent>
              </Select> */}

              {/* <Select>
                <SelectTrigger className="w-full bg-playli-primary-dark border-gray-600 text-white">
                  <SelectValue placeholder="Location" />
                </SelectTrigger>
                <SelectContent className="bg-playli-primary-dark border-gray-600">
                  <SelectItem value="new-york" className="text-white">
                    New York
                  </SelectItem>
                  <SelectItem value="los-angeles" className="text-white">
                    Los Angeles
                  </SelectItem>
                  <SelectItem value="chicago" className="text-white">
                    Chicago
                  </SelectItem>
                </SelectContent>
              </Select> */}

              {/* <div className="grid grid-cols-2 gap-2">
                <Select>
                  <SelectTrigger className="bg-playli-primary-dark border-gray-600 text-white">
                    <SelectValue placeholder="Gender" />
                  </SelectTrigger>
                  <SelectContent className="bg-playli-primary-dark border-gray-600">
                    <SelectItem value="male" className="text-white">
                      Male
                    </SelectItem>
                    <SelectItem value="female" className="text-white">
                      Female
                    </SelectItem>
                    <SelectItem value="mixed" className="text-white">
                      Mixed
                    </SelectItem>
                  </SelectContent>
                </Select>

                <Select>
                  <SelectTrigger className="bg-playli-primary-dark border-gray-600 text-white">
                    <SelectValue placeholder="Age" />
                  </SelectTrigger>
                  <SelectContent className="bg-playli-primary-dark border-gray-600">
                    <SelectItem value="18-25" className="text-white">
                      18-25
                    </SelectItem>
                    <SelectItem value="26-35" className="text-white">
                      26-35
                    </SelectItem>
                    <SelectItem value="35+" className="text-white">
                      35+
                    </SelectItem>
                  </SelectContent>
                </Select>
              </div> */}
            </div>
          
          <div className=" hidden md:block ">
            <div className=" gap-2">
              {teams.map((team, index) => (
                <div
                  key={index}
                  className="bg-playli-primary-dark rounded-xl p-3 shadow-md text-white flex flex-col"
                >
                  <img
                    src={team.avatar}
                    alt={team.organizer}
                    className="w-100 h-100  mb-3 object-cover rounded-lg"
                  />
                  <div className="flex-1">
                    <h4 className="text-sm font-medium text-white font-poppins">
                      {team.name}
                    </h4>
                    <p className="text-xs text-playli-secondary font-poppins">
                      {team.organizer}
                    </p>

                    <Badge
                      className={`text-xs px-2 py-1 w-100 rounded-md bg-transparent border ${getStatusColor(
                        team.status
                      )}`}
                    >
                      {team.status}
                    </Badge>
                  </div>
                  <p className="text-xs text-playli-secondary font-poppins">
                    {team.date}
                  </p>
                </div>
              ))}
            </div>
          </div>
          <div className="md:hidden space-y-4">
            <div className="grid grid-cols-2 sm:grid-cols-2 gap-4">
              {teams.map((team, index) => (
                 <div className="card p-2">
                <div
                  key={index}
                  className="bg-playli-primary-dark rounded-xl p-3 shadow-md text-white flex flex-col"
                >
                 
                 
                    <img
                      src={team.avatar}
                      alt={team.name}
                      className=" object-cover rounded-lg mb-3"
                    />
                

                
                  <div className="flex-1">
                    <h4 className="text-sm font-medium text-white font-poppins">
                      {team.name}
                    </h4>
                    <p className="text-xs text-playli-secondary font-poppins">
                      {team.organizer}
                    </p>

                    <Badge
                      className={`text-xs px-2 py-1 w-100 rounded-md bg-transparent border ${getStatusColor(
                        team.status
                      )}`}
                    >
                      {team.status}
                    </Badge>
                  </div>

                  {/* Date */}
                  <p className="text-xs text-playli-secondary font-poppins sm:ml-auto">
                    {team.date}
                  </p>
                </div>
                </div>
              ))}
            </div>
          </div>
        </div>
      </div>
      <EventDetailModal
        isOpen={isEventDetailOpen}
        onClose={() => setIsEventDetailOpen(false)}
        event={selectedEvent}
      />
    </div>
  );
}
