import { Dialog, DialogContent, DialogHeader } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import { X } from "lucide-react";

interface InviteDetailModalProps {
  isOpen: boolean;
  onClose: () => void;
  invite: any;
}

export function InviteDetailModal({ isOpen, onClose, invite }: InviteDetailModalProps) {
  if (!invite) return null;

  const participants = [
    {
      id: 1,
      name: "Beatrice Henderson",
      status: "Accepted",
       avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
  },
    {
      id: 2,
      name: "Rachel Jordan",
      status: "Accepted",
      avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    },
    {
      id: 3,
      name: "Ruth Freeman",
      status: "Accepted",
      avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    },
    {
      id: 4,
      name: "Natasha Sullivan",
      status: "Accepted",
       avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
  },
    {
      id: 5,
      name: "Marilyn Valdez",
      status: "Accepted",
      avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    },
    {
      id: 6,
      name: "Patrick Wagner",
      status: "Accepted",
      avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    },
    {
      id: 7,
      name: "John Doe",
      status: "Accepted",
      avatar: "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    },
    {
      id: 8,
      name: "Rebecca McDonald",
      status: "Accepted",
      avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
   },
    {
      id: 9,
      name: "Marilyn Valdez",
      status: "Accepted",
      avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40"
    }
  ];

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="bg-playli-primary border-gray-700 max-w-2xl">
      <DialogHeader>
        <div className="flex items-center justify-between">
        <h2 className="text-xl font-semibold text-white font-poppins">Invite 1</h2>
        <Button
          variant="ghost"
          onClick={onClose}
          className="text-white hover:bg-playli-primary-dark p-2"
        >
        
        </Button>
        </div>
      </DialogHeader>

      <div className="space-y-6">
        {/* Organizer Info */}
        <div className="flex items-center space-x-4">
        <img 
          src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=48&h=48"
          alt="Kyle Sanders"
          className="w-12 h-12 rounded-lg"
        />
        <div>
          <h3 className="text-lg font-semibold text-white font-poppins">Kyle Sanders</h3>
          <p className="text-sm text-playli-secondary font-poppins">Organizer</p>
        </div>
        </div>

        {/* Stats */}
        <div className="flex justify-between text-center">
        <div>
          <p className="text-sm text-white  font-poppins mb-1">Total Users :</p>
          <p className="text-sm font-bold  text-playli-secondaryfont-poppins">14</p>
        </div>
        <div>
          <p className="text-sm  text-white  font-poppins mb-1">Accepted by Users :</p>
          <p className="text-sm font-bold text-playli-secondary font-poppins">10</p>
        </div>
        <div>
          <p className="text-sm  text-white  font-poppins mb-1">Rejected by Users :</p>
          <p className="text-sm font-bold text-playli-secondary font-poppins">04</p>
        </div>
        </div>

        {/* Participants Grid */}
        <div className="bg-playli-primary   p-4 border border-playli-accent/40">
          <div className="grid grid-cols-3 gap-4">
            {participants.map((participant, idx) => (
              <div key={participant.id} className="flex items-center space-x-2 bg-playli-primary  rounded-lg p-2">
          <img
            src={participant.avatar}
            alt={participant.name}
            className="w-10 h-10 rounded-xl object-cover"
          />
            <div>
            <p className="text-xs text-white font-poppins mb-0.5">{participant.name}</p>
            <b
              className={`${
              // Show some Accepted in red, others in green
              participant.status === "Accepted"
                ? (participant.id % 2 === 0 ? "text-green-500" : "text-red-500")
                : "text-red-500"
              }  text-[10px] px-2 py-0.5 border-none`}
            >
              {participant.status}
            </b>
            </div>

              </div>
            ))}
          </div>
        </div>
      </div>
      </DialogContent>
    </Dialog>
  );
}