import { useState } from "react";
import { Dialog, DialogContent, DialogHeader } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import { ArrowLeft } from "lucide-react";

interface TeamDetailModalProps {
  isOpen: boolean;
  onClose: () => void;
  team: any;
  onInviteClick?: (invite: any) => void;
}

export function TeamDetailModal({ isOpen, onClose, team, onInviteClick }: TeamDetailModalProps) {
  if (!team) return null;

  const upcomingEvents = [
    {
      id: 1,
      name: "Marilyn Valdez",
      role: "Organizer",
      status: "Accepted",
      time: "10:00 AM",
      avatar: "https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    },
    {
      id: 2,
      name: "Invite 2",
      role: "Player",
      status: "Rejected",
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
      name: "Invite 4",
      role: "Player",
      status: "Pending",
      time: "10:00 AM",
      avatar: "https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    },
    {
      id: 5,
      name: "Invite 5",
      role: "Player",
      status: "Pending",
      time: "10:00 AM",
      avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    },
    {
      id: 6,
      name: "Invite 6",
      role: "Player",
      status: "Pending",
      time: "10:00 AM",
      avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    }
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
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="bg-playli-primary-dark border-gray-700 max-w-4xl max-h-[80vh] overflow-y-auto">
        <DialogHeader>
          <div className="flex items-center">
            <Button
              variant="ghost"
              onClick={onClose}
              className="text-white hover:bg-playli-primary-dark mr-4 p-2"
            >
              <ArrowLeft className="h-5 w-5" />
            </Button>
          </div>
        </DialogHeader>

        <div className="grid grid-cols-1 lg:grid-cols-3 gap-6">
          {/* Team Details */}
          <div className="lg:col-span-2">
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
          <div className="lg:col-span-1">
            <div className="bg-playli-primary-dark rounded-lg p-4">
              <h3 className="text-lg font-semibold text-white font-poppins mb-4">Upcoming Events</h3>
              <div className="space-y-3">
                {upcomingEvents.map((event) => (
                  <div key={event.id} className="flex items-center justify-between">
                    <div className="flex items-center space-x-3">
                      <img 
                        src={event.avatar} 
                        alt={event.name}
                        className="w-8 h-8 rounded-full"
                      />
                      <div>
                        <p className="text-sm text-white font-poppins">{event.name}</p>
                        <p className="text-xs text-playli-secondary font-poppins">{event.role}</p>
                      </div>
                    </div>
                    <div className="text-right">
                      <p className="text-xs text-playli-secondary font-poppins mb-1">{event.time}</p>
                      {event.status === "Pending" ? (
                        <div className="flex space-x-1">
                          <Button
                            size="sm"
                            className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary text-xs px-2 py-1 h-6"
                            onClick={() => onInviteClick?.(event)}
                          >
                            Accept
                          </Button>
                          <Button
                            size="sm"
                            variant="destructive"
                            className="bg-red-500 hover:bg-red-600 text-white text-xs px-2 py-1 h-6"
                          >
                            Reject
                          </Button>
                        </div>
                      ) : (
                        <Badge className={`text-xs px-2 py-1 ${getStatusColor(event.status)} border-none`}>
                          {event.status}
                        </Badge>
                      )}
                    </div>
                  </div>
                ))}
              </div>
            </div>
          </div>
        </div>
      </DialogContent>
    </Dialog>
  );
}