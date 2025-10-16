import { useState } from "react";
import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group";
import { X, CreditCard } from "lucide-react";

interface PaymentMethodModalProps {
  isOpen: boolean;
  onClose: () => void;
  onPaymentComplete: () => void;
  selectedPlan?: {
    name: string;
    price: string;
    duration: string;
  };
}

export function PaymentMethodModal({ isOpen, onClose, onPaymentComplete, selectedPlan }: PaymentMethodModalProps) {
  const [paymentMethod, setPaymentMethod] = useState("creditCard");
  const [formData, setFormData] = useState({
    cardNumber: '',
    expiryMonth: '',
    expiryYear: '',
    country: '',
    zipcode: '',
    email: ''
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    onPaymentComplete();
  };

  const countries = ['United States', 'Canada', 'United Kingdom', 'Australia'];

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-2xl bg-playli-primary-dark border-0">
        <DialogHeader className="relative">
          <button
            onClick={onClose}
            className="absolute right-0 top-0 text-gray-400 hover:text-white"
          >
           
          </button>
          <DialogTitle className="text-xl font-semibold text-white font-poppins">
            Payment Method
          </DialogTitle>
          <p className="text-sm text-playli-secondary mt-2">
            Select how you want to pay the fee.
          </p>
        </DialogHeader>

        <form onSubmit={handleSubmit} className="space-y-6">
          {/* Payment Method Selection */}
          <div>
            <RadioGroup 
              value={paymentMethod} 
              onValueChange={setPaymentMethod}
              className="flex space-x-6"
            >
              <div className="flex items-center space-x-2">
                <RadioGroupItem 
                  value="creditCard" 
                  id="creditCard"
                  className="border-playli-accent data-[state=checked]:bg-playli-accent"
                />
                <Label htmlFor="creditCard" className="text-white cursor-pointer">
                  Credit Card
                </Label>
              </div>
              <div className="flex items-center space-x-2">
                <RadioGroupItem 
                  value="pal" 
                  id="pal"
                  className="border-blue-500 data-[state=checked]:bg-blue-500"
                />
                <Label htmlFor="PayPal" className="text-blue-400 cursor-pointer">
                  PayPal
                </Label>
              </div>
            </RadioGroup>
          </div>

          {/* Credit Card Form */}
          {paymentMethod === 'creditCard' && (
            <>
              <div>
                <Label className="block text-sm font-medium text-white mb-2">Card Number</Label>
                <Input
                  type="text"
                  placeholder="Enter"
                  value={formData.cardNumber}
                  onChange={(e) => setFormData(prev => ({ ...prev, cardNumber: e.target.value }))}
                  className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
                />
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <Label className="block text-sm font-medium text-white mb-2">Expiry Month</Label>
                  <Input
                    type="text"
                    placeholder="Enter"
                    value={formData.expiryMonth}
                    onChange={(e) => setFormData(prev => ({ ...prev, expiryMonth: e.target.value }))}
                    className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
                  />
                </div>
                <div>
                  <Label className="block text-sm font-medium text-white mb-2">Expiry Year</Label>
                  <Input
                    type="text"
                    placeholder="Enter"
                    value={formData.expiryYear}
                    onChange={(e) => setFormData(prev => ({ ...prev, expiryYear: e.target.value }))}
                    className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
                  />
                </div>
              </div>

              <div className="grid grid-cols-2 gap-4">
                <div>
                  <Label className="block text-sm font-medium text-white mb-2">Country</Label>
                  <Select 
                    value={formData.country} 
                    onValueChange={(value) => setFormData(prev => ({ ...prev, country: value }))}
                  >
                    <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                      <SelectValue placeholder="Select" />
                    </SelectTrigger>
                    <SelectContent className="bg-playli-primary-dark border-gray-600">
                      {countries.map((country) => (
                        <SelectItem key={country} value={country} className="text-white">
                          {country}
                        </SelectItem>
                      ))}
                    </SelectContent>
                  </Select>
                </div>
                <div>
                  <Label className="block text-sm font-medium text-white mb-2">Zipcode</Label>
                  <Input
                    type="text"
                    placeholder="Enter"
                    value={formData.zipcode}
                    onChange={(e) => setFormData(prev => ({ ...prev, zipcode: e.target.value }))}
                    className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
                  />
                </div>
              </div>
            </>
          )}

          {/* Pal Payment Form */}
          {paymentMethod === 'pal' && (
            <div>
              <Label className="block text-sm font-medium text-white mb-2">Email</Label>
              <Input
                type="email"
                placeholder="Enter"
                value={formData.email}
                onChange={(e) => setFormData(prev => ({ ...prev, email: e.target.value }))}
                className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent focus:outline-none placeholder:text-playli-secondary"
              />
            </div>
          )}

          <Button
            type="submit"
            className="w-full bg-playli-accent hover:bg-playli-accent/90 text-playli-primary py-3 rounded-lg font-medium"
          >
            Pay Now
          </Button>
        </form>
      </DialogContent>
    </Dialog>
  );
}