import { Button } from "@/components/ui/button";
import { Calendar, Gift, Play } from "lucide-react";

interface BoostPlansSectionProps {
  onPlanSelect: (plan: any) => void;
}

export function BoostPlansSection({ onPlanSelect }: BoostPlansSectionProps) {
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
    <div className="mb-8">
      <div className="mb-6">
        <h2 className="text-xl font-semibold text-white font-poppins mb-2">Boost Event</h2>
        <p className="text-playli-secondary font-poppins">
          Select payment plan to boost the events for more visibility
        </p>
      </div>

      <div className="grid md:grid-cols-4 gap-6">
        {plans.map((plan) => {
          const Icon = plan.icon;
          return (
            <div
              key={plan.id}
              className={`rounded-xl p-6 text-center relative ${plan.className} bg-playli-primary-dark`}
            >
              <div className="w-16 h-16 bg-playli-accent/30 rounded-full mx-auto mb-4 flex items-center justify-center">
                <Icon className="h-6 w-6 text-playli-accent" />
              </div>
              <h3 className="text-lg font-semibold text-white mb-2 font-poppins">
                {plan.name}
              </h3>
              <div className="text-3xl font-bold text-playli-accent mb-2 font-inter">
                {plan.price}
              </div>
              <p className="text-playli-secondary mb-6 font-poppins">{plan.duration}</p>
              <p className="text-xs text-playli-secondary mb-6 font-poppins">
                Lorem ipsum is a dummy text
              </p>
              <Button
                className={`w-full py-3 px-6 font-medium transition-colors ${
                  plan.recommended
                    ? 'bg-playli-accent hover:bg-playli-accent/90 text-playli-primary'
                    : 'border-2 border-playli-accent text-playli-accent hover:bg-playli-accent hover:text-playli-primary bg-transparent'
                }`}
                onClick={() => onPlanSelect(plan)}
              >
                Continue
              </Button>
            </div>
          );
        })}
      </div>
    </div>
  );
}