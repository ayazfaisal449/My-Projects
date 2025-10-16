import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import { ArrowLeft } from "lucide-react";

interface TeamDetailViewProps {
  team: any;
  onBack: () => void;
  onInviteClick?: (invite: any) => void;
}

export function TeamDetailView({ team, onBack, onInviteClick }: TeamDetailViewProps) {
  if (!team) return null;

  const upcomingEvents = [
   
    {
      id: 1,
      name: "Invite 2",
      role: "Player",
      status: "Rejected",
      time: "10:00 AM",
      avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    },
     {
      id: 2,
      name: "Invite 2",
      role: "Player",
      status: "Accepted",
      time: "10:00 AM",
      avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    },
    {
      id: 3,
      name: "Invite 3",
      role: "Player",
      status: "Pending",
      time: "10:00 AM",
      avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    },
    
    {
      id: 4,
      name: "Invite 5",
      role: "Player",
      status: "Pending",
      time: "10:00 AM",
      avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    },
   
  ];

  const getStatusColor = (status: string) => {
    switch (status) {
      case "Accepted":
        return "bg-playli-accent text-playli-primary";
      case "Rejected":
        return "bg-red-500/20 text-red-400";
      case "Pending":
        return "bg-yellow-500/20 text-yellow-400";
      default:
        return "bg-gray-600 text-gray-200";
    }
  };

  return (
    <div className="bg-playli-primary-dark rounded-lg p-6">
      <div className="flex items-center mb-1">
        <Button
          variant="ghost"
          onClick={onBack}
          className="text-white hover:bg-playli-primary-dark mr-4 p-2"
        >
          <ArrowLeft className="h-5 w-5" />
        </Button>
      </div>

      <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {/* Team Details */}
        <div className="lg:col-span-2 card">
          <div className="flex items-center space-x-4 mb-6">
            <div className="w-16 h-16 bg-playli-accent rounded-lg flex items-center justify-center">
              <span className="text-2xl font-bold text-playli-primary">TS</span>
            </div>
            <div>
              <h2 className="text-2xl font-bold text-white font-poppins">{team.name}</h2>
              <p className="text-playli-secondary font-poppins">Team Type</p>
            </div>
          </div>

          <div className="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
            <div>
              <p className="text-sm text-playli-secondary font-poppins mb-1">Sports Type :</p>
              <p className="text-white font-poppins">Volleyball</p>
            </div>
            <div>
              <p className="text-sm text-playli-secondary font-poppins mb-1">Age Range :</p>
              <p className="text-white font-poppins">18 - 20</p>
            </div>
            <div>
              <p className="text-sm text-playli-secondary font-poppins mb-1">Total Users Required :</p>
              <p className="text-white font-poppins">12</p>
            </div>
            <div>
              <p className="text-sm text-playli-secondary font-poppins mb-1">Home :</p>
              <p className="text-white font-poppins">Lorem</p>
            </div>
          </div>

          <div>
            <p className="text-sm text-playli-secondary font-poppins mb-2">Description :</p>
            <p className="text-white font-poppins text-sm leading-relaxed">
              Lorem Ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo.
            </p>
          </div>
        </div>

        {/* Upcoming Events */}
        <div className="lg:col-span-1 card">
          <div className="bg-playli-primary-dark rounded-lg p-4">
            <h3 className="text-lg font-semibold text-white font-poppins mb-4">Upcoming Events</h3>
            {/* Organizer */}
            <div className="flex items-center mb-6">
              <img
          src="https://randomuser.me/api/portraits/women/44.jpg"
          alt="Organizer"
          className="w-10 h-10 rounded-lg mr-3"
              />
              <div>
          <p className="text-sm text-white font-poppins">Marilyn Valdez</p>
          <p className="text-xs text-playli-secondary font-poppins">Organizer</p>
              </div>
            </div>
            {/* Invites */}
            <div className="space-y-3">
              {upcomingEvents.map((event, idx) => (
          <div key={event.id} className="flex items-center justify-between">
            <div>
              <a
                href="#"
                className="text-playli-accent font-semibold text-sm font-poppins hover:underline"
            onClick={() => onInviteClick?.(event)}    >
                Invite {idx + 1}
              </a>
              <p className="text-xs text-playli-secondary font-poppins">{event.time}</p>
            </div>
            <div className="text-right">
              {event.status === "Accepted" && (
                <span className="bg-green-700 text-green-200 rounded-md px-20 py-2 text-xs font-semibold font-poppins">
            Accepted
                </span>
              )}
              {event.status === "Rejected" && (
                <span className="bg-red-900 text-red-400 rounded-md px-20 py-2 text-xs font-semibold font-poppins">
            Rejected
                </span>
              )}
              {/* {event.status === "Pending" && (
                <div className="flex space-x-2">
            <Button
              size="sm"
              className="bg-green-700 hover:bg-green-800 text-white text-xs px-4 py-1 h-7 font-poppins font-semibold"
            
            >
              Accept
            </Button>
            <Button
              size="sm"
              className="bg-red-600 hover:bg-red-700 text-white text-xs px-4 py-1 h-7 font-poppins font-semibold"
            >
              Reject
            </Button>
                </div>
              )} */}
            </div>
          </div>
              ))}
            </div>
          </div>
        </div>
      </div>
    </div>
  );
}