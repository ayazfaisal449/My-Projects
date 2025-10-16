import { useState } from "react";
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { X } from "lucide-react";

interface RequestedEventDetailModalProps {
  isOpen: boolean;
  onClose: () => void;
  event: any;
  onUserClick?: (user: any) => void;
}

export function RequestedEventDetailModal({ isOpen, onClose, event, onUserClick }: RequestedEventDetailModalProps) {

  const participants = [
    {
      id: 1,
      name: "Kyle Sanders",
         avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      date: "05/06/2025",
      status: "pending"
    },
    {
      id: 2,
      name: "Beatrice Henderson",
         avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      date: "05/06/2025",
      status: "pending"
    },
    {
      id: 3,
      name: "Danielle Rivera",
         avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      date: "05/06/2025",
      status: "accepted"
    },
    {
      id: 4,
      name: "Anthony Gordon",
         avatar: "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      date: "05/06/2025",
      status: "rejected"
    }
  ];

  const handleUserClick = (user: any) => {
    if (onUserClick) {
      onUserClick(user);
    }
    onClose();
  };

  const handleAccept = (userId: number) => {
    console.log('Accept user:', userId);
  };

  const handleReject = (userId: number) => {
    console.log('Reject user:', userId);
  };

  if (!event) return null;

  return (
    <>
      <Dialog open={isOpen} onOpenChange={onClose}>
        <DialogContent className="bg-playli-primary-dark border-0 max-w-xl">
          <DialogHeader className="flex flex-row items-center justify-between">
            <DialogTitle className="text-white font-poppins text-lg">
              {event.id}
            </DialogTitle>
            <button
              onClick={onClose}
              className="text-gray-400 hover:text-white transition-colors"
            >
             
            </button>
          </DialogHeader>
          
          <div className="space-y-4">
            {/* Participants List */}
            <div className="space-y-3">
              {participants.map((participant) => (
                <div 
                  key={participant.id} 
                  className="flex items-center justify-between p-3 rounded-lg border border-gray-700 hover:border-playli-accent transition-colors cursor-pointer"
                  onClick={() => handleUserClick(participant)}
                >
                  <div className="flex items-center space-x-3">
                    <img 
                      src={participant.avatar} 
                      alt={participant.name}
                      className="w-10 h-10 rounded-full"
                    />
                    <div>
                      <h4 className="text-white font-poppins font-medium text-sm">
                        {participant.name}
                      </h4>
                      <p className="text-xs text-playli-secondary font-poppins">
                        {participant.date}
                      </p>
                    </div>
                  </div>
                  
                  {participant.status === 'pending' && (
                    <div className="flex space-x-2" onClick={(e) => e.stopPropagation()}>
                      <Button
                        size="sm"
                        className="bg-playli-accent hover:bg-playli-accent/80 text-playli-primary text-xs px-3 py-1 h-auto"
                        onClick={() => handleAccept(participant.id)}
                      >
                        Accept
                      </Button>
                      <Button
                        size="sm"
                        className="bg-red-500 hover:bg-red-600 text-white text-xs px-3 py-1 h-auto"
                        onClick={() => handleReject(participant.id)}
                      >
                        Reject
                      </Button>
                    </div>
                  )}
                  
                  {participant.status === 'accepted' && (
                    <span className="text-xs text-playli-accent font-poppins bg-playli-accent/20 px-2 py-1 rounded">
                      Accepted
                    </span>
                  )}
                  
                  {participant.status === 'rejected' && (
                    <span className="text-xs text-red-400 font-poppins bg-red-500/20 px-2 py-1 rounded">
                      Rejected
                    </span>
                  )}
                </div>
              ))}
            </div>
          </div>
        </DialogContent>
      </Dialog>
    </>
  );
}