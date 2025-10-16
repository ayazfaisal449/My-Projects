import { Dialog, DialogContent } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { X, AlertCircle } from "lucide-react";
import logo from "../assets/roket.svg";
import star from "../assets/stars.svg";
interface CancelEventModalProps {
  isOpen: boolean;
  onClose: () => void;
  onYes: () => void;
  onNo: () => void;
}

export function CancelEventModal({
  isOpen,
  onClose,
  onYes,
  onNo,
}: CancelEventModalProps) {
  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-xl bg-playli-primary-dark border-0 p-0">
        <div className="relative p-6">
          <button
            onClick={onClose}
            className="absolute right-4 top-4 text-gray-400 hover:text-white"
          >
        
          </button>

          <div className="text-center">
            {/* Warning Icon */}
           <div className="relative w-50 h-50 flex items-center justify-center">
  {/* Background Star */}
  <img
    src={star}
    alt="Background Star"
    className="absolute inset-0 w-full h-full object-contain"
  />

  {/* Centered Logo */}
  <img
    src={logo}
    alt="Playli Logo"
    className="relative w-40 h-40 object-contain"
  />
</div>


            {/* Title and Description */}
            <h2 className="text-lg font-semibold text-white mb-2 mt-5 font-poppins">
          Are you sure you want to cancel the event at least 4 hours before it starts?
            </h2>
            <p className="text-sm">You may have to face a penalty for this.</p>

            {/* Action Buttons */}
            <div className="flex space-x-4 my-6  justify-center">
              <Button
                onClick={onNo}
                className="bg-red-500 hover:bg-red-600 text-white px-10 py-3 rounded-lg font-medium"
              >
                No
              </Button>
              <Button
                onClick={onYes}
                className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary px-10 py-3 rounded-lg font-medium"
              >
                Yes
              </Button>
            </div>
          </div>
        </div>
      </DialogContent>
    </Dialog>
  );
}
