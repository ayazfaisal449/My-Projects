import { Dialog, DialogContent } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { X, Rocket } from "lucide-react";

interface BoostConfirmationModalProps {
  isOpen: boolean;
  onClose: () => void;
  onYes: () => void;
  onNo: () => void;
}

export function BoostConfirmationModal({ isOpen, onClose, onYes, onNo }: BoostConfirmationModalProps) {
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
            {/* Rocket Icon */}
            <div className="mb-6 flex justify-center">
              <div className="relative">
                <div className="w-20 h-20 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full flex items-center justify-center">
                  <Rocket className="w-10 h-10 text-white" />
                </div>
                {/* Stars around rocket */}
                <div className="absolute -top-2 -right-2 w-4 h-4 bg-yellow-400 rounded-full animate-pulse"></div>
                <div className="absolute -bottom-2 -left-2 w-3 h-3 bg-yellow-300 rounded-full animate-pulse delay-200"></div>
                <div className="absolute top-2 -left-4 w-2 h-2 bg-yellow-200 rounded-full animate-pulse delay-400"></div>
              </div>
            </div>

            {/* Title and Description */}
            <h2 className="text-xl font-semibold text-white mb-2 font-poppins">
              Do you want to boost your event
            </h2>
            <h2 className="text-xl font-semibold text-white mb-6 font-poppins">
              for more visibility ?
            </h2>

            {/* Action Buttons */}
            <div className="flex space-x-4 justify-center">
              <Button
                onClick={onNo}
                className="bg-red-500 hover:bg-red-600 text-white px-8 py-3 rounded-lg font-medium"
              >
                No
              </Button>
              <Button
                onClick={onYes}
                className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary px-8 py-3 rounded-lg font-medium"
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