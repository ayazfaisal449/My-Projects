import { useState } from "react";
import { Dialog, DialogContent, DialogHeader } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import { Rocket, Calendar, Gift, Play, X } from "lucide-react";

interface BoostModalProps {
  isOpen: boolean;
  onClose: () => void;
  eventId?: string;
  onPlanSelect?: (plan: any) => void;
}

export function BoostModal({ isOpen, onClose, eventId, onPlanSelect }: BoostModalProps) {
  const [showConfirmation, setShowConfirmation] = useState(true);
  const [showPlans, setShowPlans] = useState(false);

  const handleYes = () => {
    setShowConfirmation(false);
    setShowPlans(true);
  };

  const handleNo = () => {
    onClose();
    setShowConfirmation(true);
    setShowPlans(false);
  };

  const handlePlanSelect = (planId: string) => {
    const selectedPlan = plans.find(p => p.id === planId);
    if (onPlanSelect && selectedPlan) {
      onPlanSelect(selectedPlan);
    }
    onClose();
    setShowConfirmation(true);
    setShowPlans(false);
  };

  const handleClose = () => {
    onClose();
    setShowConfirmation(true);
    setShowPlans(false);
  };

  const plans = [
    {
      id: 'light',
      name: 'Light Boosted',
      price: '€1.99',
      duration: '24 Hours',
      icon: Play,
      className: 'border-2 border-dashed border-playli-accent'
    },
    {
      id: 'standard',
      name: 'Standard Boosted',
      price: '€4.99',
      duration: '3 Days',
      icon: Calendar,
      className: 'border-2 border-playli-accent bg-playli-accent/5',
      recommended: true
    },
    {
      id: 'pro',
      name: 'Pro Boosted',
      price: '€8.99',
      duration: '7 Days',
      icon: Gift,
      className: 'border-2 border-dashed border-playli-accent'
    }
  ];

  return (
    <Dialog open={isOpen} onOpenChange={handleClose}>
      <DialogContent className="bg-playli-primary-dark border-gray-700 text-white max-w-2xl">
        <Button
          variant="ghost"
          size="sm"
          className="absolute top-4 right-4 text-playli-secondary hover:text-white"
          onClick={handleClose}
        >
         
        </Button>

        {showConfirmation && (
          <div className="text-center p-8">
            <div className="w-20 h-20 bg-gradient-to-br from-purple-500 to-pink-500 rounded-full mx-auto mb-4 flex items-center justify-center">
              <Rocket className="h-8 w-8 text-white" />
            </div>
            <h3 className="text-xl font-semibold text-white mb-6 font-poppins">
              Would you like to further boost this event by utilizing an additional plan?
            </h3>
            <div className="flex space-x-4 justify-center">
              <Button
                className="flex-1 max-w-32 bg-red-500 hover:bg-red-600 text-white font-medium"
                 onClick={handleClose}
              >
                No
              </Button>
              <Button
                className="flex-1 max-w-32 bg-playli-accent hover:bg-playli-accent/90 text-playli-primary font-medium"
                 onClick={handleClose}
              >
                Yes
              </Button>
            </div>
          </div>
        )}

        {showPlans && (
          <div>
            <DialogHeader className="mb-8">
              <h2 className="text-2xl font-semibold text-white font-poppins">Boost Event</h2>
              <p className="text-playli-secondary font-poppins">
                Select payment plan to boost the events for more visibility
              </p>
            </DialogHeader>

            <div className="text-center">
              <p className="text-white mb-6">Plan selection will appear in Your Events tab</p>
              <Button
                onClick={onClose}
                className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary px-8 py-3 rounded-lg font-medium"
              >
                Continue
              </Button>
            </div>
          </div>
        )}
      </DialogContent>
    </Dialog>
  );
}
