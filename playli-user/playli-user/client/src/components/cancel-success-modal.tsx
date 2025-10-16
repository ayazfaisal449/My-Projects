import { Dialog, DialogContent } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { CheckCircle } from "lucide-react";

interface CancelSuccessModalProps {
  isOpen: boolean;
  onClose: () => void;
  onContinue: () => void;
}

export function CancelSuccessModal({ isOpen, onClose, onContinue }: CancelSuccessModalProps) {
  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-xl bg-playli-primary-dark border-0    p-0">
        <div className="relative p-6">
          <div className="text-center">
            {/* Success Icon */}
            <div className="mb-6 flex justify-center">
              <div className="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center border-4 border-playli-accent">
                <div className="w-12 h-12 bg-playli-accent rounded-full flex items-center justify-center">
                  <CheckCircle className="w-6 h-6 text-playli-primary" />
                </div>
              </div>
            </div>

            {/* Title */}
            <h2 className="text-xl mb-10 font-semibold text-white mb-2 font-poppins">
              Event Cancelled  Successfully!
            </h2>
           

            {/* Continue Button */}
            <Button
              onClick={onContinue}
              className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary px-8 py-3 rounded-lg font-medium"
            >
              Continue
            </Button>
          </div>
        </div>
      </DialogContent>
    </Dialog>
  );
}