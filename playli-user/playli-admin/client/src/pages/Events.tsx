import { useState } from "react";
import { Search, Eye, MessageCircle } from "lucide-react";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";

import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import { Badge } from "@/components/ui/badge";
import UserDetailsModal from "@/components/modals/UserDetailsModal";

import {
  Table,
  TableBody,
  TableCell,
  TableHead,
  TableHeader,
  TableRow,
} from "@/components/ui/table";
import EventDetailsModal from "@/components/modals/EventDetailsModal";
import ChatModal from "@/components/modals/ChatModal";
interface EventDetailsModalProps {
  event: any | null;
  isOpen: boolean;
  onClose: () => void;
  onEventDetail?: (eventId: number) => void;
}

// Static events data to match the design
const staticEvents = [
  {
    id: 1,
    organizerName: "Francine Jackson",
    organizerAvatar:
      "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face",
    eventName: "Europa Gala",
    paymentStatus: "Pro Boosted",
    totalUsers: "05",
    title: "Europa Gala",
    description:
      "An exclusive gala event featuring live music and entertainment",
    location: "Vienna, Austria",
    eventDate: new Date("2024-12-25"),
    price: "€89",
    image:
      "https://images.unsplash.com/photo-1492684223066-81342ee5ff30?w=400&h=300&fit=crop",
  },
  {
    id: 2,
    organizerName: "Sandra Cooper",
    organizerAvatar:
      "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face",
    eventName: "FestivU",
    paymentStatus: "Standard Boosted",
    totalUsers: "10",
    title: "FestivU",
    description: "University festival with live bands and food stalls",
    location: "London, UK",
    eventDate: new Date("2024-11-30"),
    price: "£45",
    image:
      "https://images.unsplash.com/photo-1533174072545-7a4b6ad7a6c3?w=400&h=300&fit=crop",
  },
  {
    id: 3,
    organizerName: "Marie Hayes",
    organizerAvatar:
      "https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?w=100&h=100&fit=crop&crop=face",
    eventName: "Oriental Carnival",
    paymentStatus: "Light Boosted",
    totalUsers: "12",
    title: "Oriental Carnival",
    description: "Traditional Asian cultural festival with performances",
    location: "Tokyo, Japan",
    eventDate: new Date("2024-12-15"),
    price: "¥5500",
    image:
      "https://images.unsplash.com/photo-1578662996442-48f60103fc96?w=400&h=300&fit=crop",
  },
  {
    id: 4,
    organizerName: "Alex Henderson",
    organizerAvatar:
      "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?w=100&h=100&fit=crop&crop=face",
    eventName: "Europa Gala",
    paymentStatus: "Pro Boosted",
    totalUsers: "10",
    title: "Europa Gala",
    description: "Classical music concert with orchestra",
    location: "Berlin, Germany",
    eventDate: new Date("2024-12-20"),
    price: "€95",
    image:
      "https://images.unsplash.com/photo-1493225457124-a3eb161ffa5f?w=400&h=300&fit=crop",
  },
  {
    id: 5,
    organizerName: "Kyle Sanders",
    organizerAvatar:
      "https://images.unsplash.com/photo-1507591064344-4c6ce005b128?w=100&h=100&fit=crop&crop=face",
    eventName: "Oriental Carnival",
    paymentStatus: "Standard Boosted",
    totalUsers: "08",
    title: "Oriental Carnival",
    description: "Street food festival with Asian cuisine",
    location: "Bangkok, Thailand",
    eventDate: new Date("2024-11-25"),
    price: "฿1200",
    image:
      "https://images.unsplash.com/photo-1414235077428-338989a2e8c0?w=400&h=300&fit=crop",
  },
  {
    id: 6,
    organizerName: "Beatrice Henderson",
    organizerAvatar:
      "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face",
    eventName: "Oriental Carnival",
    paymentStatus: "Light Boosted",
    totalUsers: "05",
    title: "Oriental Carnival",
    description: "Traditional dance and music performances",
    location: "Seoul, South Korea",
    eventDate: new Date("2024-12-05"),
    price: "₩65000",
    image:
      "https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=400&h=300&fit=crop",
  },
  {
    id: 7,
    organizerName: "Danielle Rivera",
    organizerAvatar:
      "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face",
    eventName: "Europa Gala",
    paymentStatus: "Pro Boosted",
    totalUsers: "04",
    title: "Europa Gala",
    description: "Wine tasting and cultural evening",
    location: "Paris, France",
    eventDate: new Date("2024-12-10"),
    price: "€120",
    image:
      "https://images.unsplash.com/photo-1510076857177-7470076d4098?w=400&h=300&fit=crop",
  },
  {
    id: 8,
    organizerName: "Anthony Gordon",
    organizerAvatar:
      "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=face",
    eventName: "FestivU",
    paymentStatus: "Standard Boosted",
    totalUsers: "05",
    title: "FestivU",
    description: "Student music festival with local bands",
    location: "Manchester, UK",
    eventDate: new Date("2024-11-28"),
    price: "£35",
    image:
      "https://images.unsplash.com/photo-1459749411175-04bf5292ceea?w=400&h=300&fit=crop",
  },
  {
    id: 9,
    organizerName: "Emma Vargas",
    organizerAvatar:
      "https://images.unsplash.com/photo-1544725176-7c40e5a71c5e?w=100&h=100&fit=crop&crop=face",
    eventName: "Europa Gala",
    paymentStatus: "Light Boosted",
    totalUsers: "10",
    title: "Europa Gala",
    description: "Art exhibition and gallery opening",
    location: "Rome, Italy",
    eventDate: new Date("2024-12-18"),
    price: "€75",
    image:
      "https://images.unsplash.com/photo-1536924430914-91f9e2041b83?w=400&h=300&fit=crop",
  },
  {
    id: 10,
    organizerName: "Bianca Gray",
    organizerAvatar:
      "https://images.unsplash.com/photo-1534528741775-53994a69daeb?w=100&h=100&fit=crop&crop=face",
    eventName: "Oriental Carnival",
    paymentStatus: "Pro Boosted",
    totalUsers: "12",
    title: "Oriental Carnival",
    description: "Martial arts demonstration and workshop",
    location: "Hong Kong",
    eventDate: new Date("2024-12-08"),
    price: "HK$580",
    image:
      "https://images.unsplash.com/photo-1544551763-46a013bb70d5?w=400&h=300&fit=crop",
  },
  {
    id: 11,
    organizerName: "Frank Wade",
    organizerAvatar:
      "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?w=100&h=100&fit=crop&crop=face",
    eventName: "Europa Gala",
    paymentStatus: "Standard Boosted",
    totalUsers: "12",
    title: "Europa Gala",
    description: "Classical ballet performance",
    location: "Barcelona, Spain",
    eventDate: new Date("2024-12-22"),
    price: "€85",
    image:
      "https://images.unsplash.com/photo-1518611012118-696072aa579a?w=400&h=300&fit=crop",
  },
  {
    id: 12,
    organizerName: "Carolyn Ramirez",
    organizerAvatar:
      "https://images.unsplash.com/photo-1489424731084-a5d8b219a5bb?w=100&h=100&fit=crop&crop=face",
    eventName: "FestivU",
    paymentStatus: "Light Boosted",
    totalUsers: "08",
    title: "FestivU",
    description: "Campus comedy night and entertainment",
    location: "Edinburgh, UK",
    eventDate: new Date("2024-12-02"),
    price: "£25",
    image:
      "https://images.unsplash.com/photo-1566737236500-c8ac43014a8e?w=400&h=300&fit=crop",
  },
  {
    id: 13,
    organizerName: "Louisa Lawson",
    organizerAvatar:
      "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face",
    eventName: "Europa Gala",
    paymentStatus: "Pro Boosted",
    totalUsers: "04",
    title: "Europa Gala",
    description: "Opera performance in historic venue",
    location: "Vienna, Austria",
    eventDate: new Date("2024-12-28"),
    price: "€150",
    image:
      "https://images.unsplash.com/photo-1549451371-64aa98a6f660?w=400&h=300&fit=crop",
  },
];

// Static event participants for event details modal
const eventParticipants = [
  {
    id: 1,
    fullName: "Kyle Sanders",
    avatar:
      "https://images.unsplash.com/photo-1507591064344-4c6ce005b128?w=100&h=100&fit=crop&crop=face",
    role: "User",
  },
  {
    id: 2,
    fullName: "Beatrice Henderson",
    avatar:
      "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face",
    role: "User",
  },
  {
    id: 3,
    fullName: "Danielle Rivera",
    avatar:
      "https://images.unsplash.com/photo-1494790108755-2616b612b5c0?w=100&h=100&fit=crop&crop=face",
    role: "User",
  },
  {
    id: 4,
    fullName: "Anthony Gordon",
    avatar:
      "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=face",
    role: "User",
  },
  {
    id: 5,
    fullName: "Kyle Sanders",
    avatar:
      "https://images.unsplash.com/photo-1507591064344-4c6ce005b128?w=100&h=100&fit=crop&crop=face",
    role: "User",
  },
  {
    id: 6,
    fullName: "Beatrice Henderson",
    avatar:
      "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?w=100&h=100&fit=crop&crop=face",
    role: "User",
  },
  {
    id: 7,
    fullName: "Danielle Rivera",
    avatar:
      "https://images.unsplash.com/photo-1494790108755-2616b612b5c0?w=100&h=100&fit=crop&crop=face",
    role: "User",
  },
  {
    id: 8,
    fullName: "Anthony Gordon",
    avatar:
      "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?w=100&h=100&fit=crop&crop=face",
    role: "User",
  },
];

export default function Events({
  event,
  isOpen,
  onClose,
  onEventDetail,
}: EventDetailsModalProps) {
  const [searchTerm, setSearchTerm] = useState("");
  const [selectedEvent, setSelectedEvent] = useState<any>(null);
  const [selectedUser, setSelectedUser] = useState<any>(null);
  const [showDetails, setShowDetails] = useState(false);
  const [showChat, setShowChat] = useState(false);
  const [chatEventId, setChatEventId] = useState<number | null>(null);
  const [showUsersDialog, setShowUsersDialog] = useState(false);
  const [selectedEventId, setSelectedEventId] = useState<number | null>(null);

 const handleTotalUsersClick = (eventId: number) => {
    setSelectedEventId(eventId);
    setShowUsersDialog(true);
  };

  const filteredEvents = staticEvents.filter(
    (event) =>
      event.organizerName.toLowerCase().includes(searchTerm.toLowerCase()) ||
      event.eventName.toLowerCase().includes(searchTerm.toLowerCase()) ||
      event.paymentStatus.toLowerCase().includes(searchTerm.toLowerCase())
  );

  const handleViewDetails = (event: any) => {
    const eventWithParticipants = {
      ...event,
      organizerId: 1,
      createdAt: new Date(),
      participants: eventParticipants, // Assign static participants
    };
    setSelectedEvent(eventWithParticipants);
    setShowDetails(true);
  };

  const handleOpenChat = (eventId: number) => {
    setChatEventId(eventId);
    setShowChat(true);
    setShowDetails(false); // Close details modal when opening chat
  };

 

  const getStatusBadgeColor = (status: string) => {
    switch (status) {
      case "Pro Boosted":
        return "bg-playli-accent text-white";
      case "Standard Boosted":
        return "bg-yellow-500 text-white";
      case "Light Boosted":
        return "bg-blue-500 text-white";
      default:
        return "bg-gray-500 text-white";
    }
  };

  return (
    <div className="p-6">
      <Card className="playli-secondary border-gray-700">
        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-4">
          <CardTitle className="text-xl font-semibold text-white">
            Events
          </CardTitle>
          <div className="relative w-80">
            <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400 w-4 h-4" />
            <Input
              placeholder="Search here..."
              value={searchTerm}
              onChange={(e) => setSearchTerm(e.target.value)}
              className="pl-10 bg-gray-700 text-white border-gray-600 focus:border-playli-accent"
            />
          </div>
        </CardHeader>

        <CardContent>
          <div className="rounded-lg overflow-hidden">
            <Table>
              <TableHeader style={{ backgroundColor: "#16db6521" }}>
                <TableRow className="border-gray-700 hover:bg-gray-800">
                  <TableHead className="text-gray-400 font-medium">
                    Organizer Name
                  </TableHead>
                  <TableHead className="text-gray-400 font-medium">
                    Event Name
                  </TableHead>
                  <TableHead className="text-gray-400 font-medium">
                    Payment Status
                  </TableHead>
                  <TableHead className="text-gray-400 font-medium">
                    Total Users
                  </TableHead>
                  <TableHead className="text-gray-400 font-medium text-right">
                    Action
                  </TableHead>
                </TableRow>
              </TableHeader>
              <TableBody>
                {filteredEvents.length === 0 ? (
                  <TableRow>
                    <TableCell
                      colSpan={5}
                      className="text-center py-8 text-gray-400"
                    >
                      No events found
                    </TableCell>
                  </TableRow>
                ) : (
                  filteredEvents.map((event) => (
                    <TableRow
                      key={event.id}
                      className="border-gray-700 hover:bg-gray-800"
                    >
                      <TableCell className="py-4">
                        <div className="flex items-center space-x-3">
                          <Avatar className="w-10 h-10">
                            <AvatarImage src={event.organizerAvatar} />
                            <AvatarFallback className="bg-gray-600">
                              {event.organizerName
                                .split(" ")
                                .map((n) => n[0])
                                .join("")}
                            </AvatarFallback>
                          </Avatar>
                          <span className="text-white font-medium">
                            {event.organizerName}
                          </span>
                        </div>
                      </TableCell>
                      <TableCell className="text-gray-300">
                        {event.eventName}
                      </TableCell>
                      <TableCell className="text-playli-accent font-medium">
                        {event.paymentStatus}
                      </TableCell>
                      <TableCell
                        className="text-playli-blue font-medium underline"
                      onClick={() => handleTotalUsersClick(event.id)}
                      >
                        {event.totalUsers}
                      </TableCell>
                      <TableCell className="text-right">
                        <div className="flex items-center justify-end space-x-2">
                          <Button
                            variant="ghost"
                            size="sm"
                          onClick={() => handleViewDetails(event)}
                            className="text-blue-400 hover:text-blue-300 hover:bg-blue-900/20"
                          >
                            <Eye className="w-4 h-4"  />
                          </Button>
                        </div>
                      </TableCell>
                    </TableRow>
                  ))
                )}
              </TableBody>
            </Table>
          </div>

          {/* Pagination */}
          <div className="flex items-center justify-between pt-6">
            <p className="text-sm text-gray-400">
              Showing 1 to 12 of 57 entries
            </p>
            <div className="flex items-center space-x-2">
              <Button
                variant="outline"
                size="sm"
                className="border-gray-600 text-gray-400 hover:bg-gray-700 rounded-full w-8 h-8 p-0"
              >
                &lt;
              </Button>
              <div className="flex space-x-1">
                {[1, 2, 3, 4, 5, 6, 7, 8].map((page) => (
                  <Button
                    key={page}
                    variant={page === 2 ? "default" : "ghost"}
                    size="sm"
                    className={
                      page === 2
                        ? "bg-playli-accent text-white hover:bg-playli-accent/90 rounded-full w-8 h-8 p-0"
                        : "text-gray-400 hover:bg-gray-700 rounded-full w-8 h-8 p-0"
                    }
                  >
                    {page}
                  </Button>
                ))}
              </div>
              <Button
                variant="outline"
                size="sm"
                className="border-gray-600 text-gray-400 hover:bg-gray-700 rounded-full w-8 h-8 p-0"
              >
                &gt;
              </Button>
            </div>
          </div>
        </CardContent>
      </Card>
        <EventDetailsModal
        event={selectedEvent}
        isOpen={showDetails}
        onClose={() => setShowDetails(false)}
        onOpenChat={handleOpenChat}
      />

      {/* Chat Modal */}
      <ChatModal
        eventId={chatEventId}
        isOpen={showChat}
        onClose={() => setShowChat(false)}
      />

      {/* Total Users Dialog */}
      <Dialog open={showUsersDialog} onOpenChange={setShowUsersDialog}>
        <DialogContent className="sm:max-w-2xl h-[450px] bg-[#112032] border-gray-700 flex flex-col p-0 rounded-lg shadow-lg">
          <DialogHeader className="p-4 border-b border-gray-700">
            <DialogTitle className="text-xl font-semibold text-white">
              Event Details : Event E-{selectedEventId}
            </DialogTitle>
          </DialogHeader>
          <div className="space-y-6 p-4">
            <div className="grid grid-cols-2 gap-4">
              {eventParticipants.map((participant) => (
                <div
                  key={participant.id}
                  className="flex items-center space-x-3 p-3  rounded-lg"
                >
                  <Avatar className="w-12 h-12">
                    <AvatarImage src={participant.avatar} />
                    <AvatarFallback className="bg-gray-600">
                      {participant.fullName.split(" ").map((n) => n[0]).join("")}
                    </AvatarFallback>
                  </Avatar>
                  <div>
<p className="text-[#27ae60] font-medium underline" onClick={() => onEventDetail?.(participant.id)}>{participant.fullName}</p>
                    <p className="text-gray-400 text-sm">{participant.role}</p>
                  </div>
                </div>
              ))} 
            </div>
          </div>
        </DialogContent>
      </Dialog>

      {/* User Details Modal (unchanged, included for completeness) */}
      <UserDetailsModal
        user={selectedUser}
        isOpen={showDetails}
        onClose={() => setShowDetails(false)}
      />
    </div>
  );
}
