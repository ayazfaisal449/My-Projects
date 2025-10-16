import { useState } from "react";
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { Textarea } from "@/components/ui/textarea";
import { X, AlertCircle } from "lucide-react";

interface CancelReasonModalProps {
  isOpen: boolean;
  onClose: () => void;
  onSubmit: (reason: string) => void;
}

export function CancelReasonModal({ isOpen, onClose, onSubmit }: CancelReasonModalProps) {
  const [reason, setReason] = useState('');

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    onSubmit(reason);
  };

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-xl bg-playli-primary-dark border-0">
        <div className="relative">
          <button
            onClick={onClose}
            className="absolute right-0 top-0 text-gray-400 hover:text-white"
          >
            
          </button>

          <div className="text-center mb-6">
            {/* Warning Icon */}
            <div className="mb-4 flex justify-center">
              <div className="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center border-4 border-red-500">
                <div className="w-10 h-10 bg-red-500 rounded-full flex items-center justify-center">
                  <X className="w-5 h-5 text-white" />
                </div>
              </div>
            </div>

            <h2 className="text-lg font-semibold text-white mb-6 font-poppins">
              Reason for Cancelling the event
            </h2>
          </div>

          <form onSubmit={handleSubmit} className="space-y-6">
            <div>
              <Textarea
                placeholder="Enter"
                rows={4}
                value={reason}
                onChange={(e) => setReason(e.target.value)}
                className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none resize-none placeholder:text-playli-secondary"
              />
            </div>

            <Button
              type="submit"
              className="w-full bg-playli-accent hover:bg-playli-accent/90 text-playli-primary py-3 rounded-lg font-medium"
            >
              Submit
            </Button>
          </form>
        </div>
      </DialogContent>
    </Dialog>
  );
}