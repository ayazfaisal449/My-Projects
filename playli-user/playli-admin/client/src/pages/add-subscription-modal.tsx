import { useState } from "react";
import { X } from "lucide-react";
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Textarea } from "@/components/ui/textarea";

interface AddSubscriptionModalProps {
  onClose: () => void;
}

export default function AddSubscriptionModal({ onClose }: AddSubscriptionModalProps) {
  const [formData, setFormData] = useState({
    planName: "",
    price: "",
    duration: "",
    features: ""
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    // Handle form submission here
    console.log("New subscription plan:", formData);
    onClose();
  };

  const handleInputChange = (field: string, value: string) => {
    setFormData(prev => ({ ...prev, [field]: value }));
  };

  return (
    <Dialog open={true} onOpenChange={onClose}>
      <DialogContent className="bg-slate-800 border-slate-700 w-full max-w-md">
        <DialogHeader className="border-b border-slate-700 pb-4">
          <div className="flex items-center justify-between">
            <DialogTitle className="text-xl font-bold text-slate-50">
              Add Subscription Plan
            </DialogTitle>
            <button 
              onClick={onClose}
              className="text-slate-400 hover:text-slate-300 transition-colors"
            >
              <X size={20} />
            </button>
          </div>
        </DialogHeader>
        
        <form onSubmit={handleSubmit} className="space-y-4 pt-4">
          <div className="grid grid-cols-2 gap-4">
            <div>
              <Label className="text-slate-300 text-sm font-medium">Plan Name</Label>
              <Input
                value={formData.planName}
                onChange={(e) => handleInputChange("planName", e.target.value)}
                placeholder="Enter"
                className="mt-2 bg-slate-700 border-slate-600 text-slate-50 placeholder-slate-400 focus:ring-emerald-500"
              />
            </div>
            <div>
              <Label className="text-slate-300 text-sm font-medium">Price</Label>
              <Input
                value={formData.price}
                onChange={(e) => handleInputChange("price", e.target.value)}
                placeholder="Enter"
                className="mt-2 bg-slate-700 border-slate-600 text-slate-50 placeholder-slate-400 focus:ring-emerald-500"
              />
            </div>
          </div>
          
          <div>
            <Label className="text-slate-300 text-sm font-medium">Duration</Label>
            <Input
              value={formData.duration}
              onChange={(e) => handleInputChange("duration", e.target.value)}
              placeholder="Enter"
              className="mt-2 bg-slate-700 border-slate-600 text-slate-50 placeholder-slate-400 focus:ring-emerald-500"
            />
          </div>
          
          <div>
            <Label className="text-slate-300 text-sm font-medium">Features</Label>
            <Textarea
              value={formData.features}
              onChange={(e) => handleInputChange("features", e.target.value)}
              placeholder="Enter"
              rows={3}
              className="mt-2 bg-slate-700 border-slate-600 text-slate-50 placeholder-slate-400 focus:ring-emerald-500"
            />
          </div>
          
          <Button 
            type="submit" 
            className="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-3"
          >
            Add
          </Button>
        </form>
      </DialogContent>
    </Dialog>
  );
}
