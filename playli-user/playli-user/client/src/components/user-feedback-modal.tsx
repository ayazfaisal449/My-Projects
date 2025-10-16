import { useState } from "react";
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { X, Star } from "lucide-react";
  import logo from "../assets/ilusteration.png";
interface UserFeedbackModalProps {
  isOpen: boolean;
  onClose: () => void;
  user: any;
  eventId?: string;
}

export function UserFeedbackModal({ isOpen, onClose, user, eventId }: UserFeedbackModalProps) {
  const [rating, setRating] = useState(4);

  const handleStarClick = (starRating: number) => {
    setRating(starRating);
  };

  const handleSubmit = () => {
    console.log('Submit rating:', rating, 'for user:', user?.name);
    onClose();
  };

  if (!user) return null;

  return (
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
          {/* Rate the user */}
          <div className="flex justify-between">
   <div className="">
            <h3 className="text-white font-poppins font-medium mb-4">
              Rate the user :
            </h3>
            
            {/* Star Rating */}
            <div className="flex justify-start space-x-2 mb-6">
              {[1, 2, 3, 4, 5].map((star) => (
                <button
                  key={star}
                  onClick={() => handleStarClick(star)}
                  className="transition-colors"
                >
                  <Star
                    className={`h-5 w-5 ${
                      star <= rating 
                        ? 'text-yellow-400 fill-yellow-400' 
                        : 'text-gray-600 hover:text-yellow-400'
                    }`}
                  />
                </button>
              ))}
            </div>
          </div>
          <div>
      <img src={logo} alt="Playli for Logo" className="h-60 w-60" />
          </div>
       
          </div>
       
                         

          {/* Submit Button */}
          <div className="flex justify-start">
  <Button
            onClick={handleSubmit}
            className="w-80 bg-playli-accent hover:bg-playli-accent/80 text-playli-primary font-semibold font-poppins"
          >
            Submit
          </Button>
          </div>
        
        </div>
      </DialogContent>
    </Dialog>
  );
}