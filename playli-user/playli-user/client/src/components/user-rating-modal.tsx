import { useState } from "react";
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { X, Star } from "lucide-react";

interface UserRatingModalProps {
  isOpen: boolean;
  onClose: () => void;
  user: any;
  eventId?: string;
  onNext?: (user: any) => void;
}

export function UserRatingModal({ isOpen, onClose, user, eventId, onNext }: UserRatingModalProps) {
  const handleNext = () => {
    if (onNext) {
      onNext(user);
    }
    onClose();
  };

  if (!user) return null;

  return (
    <>
      <Dialog open={isOpen} onOpenChange={onClose}>
        <DialogContent className="bg-playli-primary-dark border-0 max-w-xl">
          <DialogHeader className="flex flex-row items-center justify-between">
            <DialogTitle className="text-white font-poppins text-lg">
              {eventId}
            </DialogTitle>
            <button
              onClick={onClose}
              className="text-gray-400 hover:text-white transition-colors"
            >
              
            </button>
          </DialogHeader>
          
          <div className="space-y-6">
            {/* User Info */}
            <div className="flex items-center space-x-3">
              <img 
                src={user.avatar || "/api/placeholder/40/40"} 
                alt={user.name}
                className="w-12 h-12 rounded-full"
              />
              <div>
                <h3 className="text-white font-poppins font-medium">
                  {user.name}
                </h3>
                <p className="text-sm text-playli-secondary font-poppins">
                  20 yrs
                </p>
              </div>
              <div className="ml-auto flex items-center space-x-1">
                {[1, 2, 3, 4, 5].map((star) => (
                  <Star
                    key={star}
                    className={`h-4 w-4 ${
                      star <= 4 ? 'text-yellow-400 fill-yellow-400' : 'text-gray-600'
                    }`}
                  />
                ))}
                <span className="text-sm text-white font-poppins ml-1">/5</span>
              </div>
            </div>

            {/* User Details */}
            <div className="grid grid-cols-3 gap-4 text-sm">
              <div>
                <p className="text-playli-secondary font-poppins">Sports Type :</p>
                <p className="text-white font-poppins">Football</p>
              </div>
              <div>
                <p className="text-playli-secondary font-poppins">Gender :</p>
                <p className="text-white font-poppins">Female</p>
              </div>
              <div>
                <p className="text-playli-secondary font-poppins">Skill Level :</p>
                <p className="text-white font-poppins">Beginner</p>
              </div>
            </div>

            {/* Next Button */}
            <Button
              onClick={handleNext}
              className="w-full bg-playli-accent hover:bg-playli-accent/80 text-playli-primary font-semibold font-poppins"
            >
              Next
            </Button>
          </div>
        </DialogContent>
      </Dialog>
    </>
  );
}