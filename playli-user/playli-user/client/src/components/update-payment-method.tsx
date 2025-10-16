import { useState } from "react";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { RadioGroup, RadioGroupItem } from "@/components/ui/radio-group";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";

export function UpdatePaymentMethod() {
  const [paymentMethod, setPaymentMethod] = useState('credit-card');
  const [formData, setFormData] = useState({
    cardNumber: '121-967-440-',
    expiryMonth: 'May',
    expiryYear: '2026',
    country: 'France',
    zipcode: '0000'
  });

  const handleSave = () => {
    // Save logic here
    console.log('Saving payment method...');
  };

  return (
    <Card className="bg-playli-primary-dark border-gray-700">
      <CardHeader>
        <CardTitle className="text-xl font-semibold text-white font-poppins">
          Update Payment Method
        </CardTitle>
      </CardHeader>
      <CardContent className="space-y-6">
        <div>
          <Label className="text-sm font-medium text-playli-secondary mb-3 block">
            Select how you want to pay the fee.
          </Label>
          <RadioGroup value={paymentMethod} onValueChange={setPaymentMethod} className="flex space-x-6">
            <div className="flex items-center space-x-2">
              <RadioGroupItem 
                value="credit-card" 
                id="credit-card" 
                className="border-playli-accent text-playli-accent" 
              />
              <Label htmlFor="credit-card" className="text-white font-poppins">
                Credit Card
              </Label>
            </div>
            <div className="flex items-center space-x-2">
              <RadioGroupItem 
                value="paypal" 
                id="paypal" 
                className="border-playli-accent text-playli-accent" 
              />
              <Label htmlFor="paypal" className="text-blue-400 font-poppins">
                PayPal
              </Label>
            </div>
          </RadioGroup>
        </div>

        {paymentMethod === 'credit-card' && (
          <div className="space-y-4">
            <div>
              <Label htmlFor="cardNumber" className="text-sm font-medium text-playli-secondary">
                Card Number
              </Label>
              <Input
                id="cardNumber"
                value={formData.cardNumber}
                onChange={(e) => setFormData({...formData, cardNumber: e.target.value})}
                className="bg-playli-primary-dark  border-gray-600 text-white placeholder-gray-400"
                placeholder="121-967-440-"
              />
            </div>

            <div className="grid grid-cols-2 gap-4">
              <div>
                <Label htmlFor="expiryMonth" className="text-sm font-medium text-playli-secondary">
                  Expiry Month
                </Label>
                <Select value={formData.expiryMonth} onValueChange={(value) => setFormData({...formData, expiryMonth: value})}>
                  <SelectTrigger className="bg-playli-primary-dark  border-gray-600 text-white">
                    <SelectValue placeholder="May" />
                  </SelectTrigger>
                  <SelectContent className="bg-playli-primary-dark  border-gray-600">
                    <SelectItem value="January">January</SelectItem>
                    <SelectItem value="February">February</SelectItem>
                    <SelectItem value="March">March</SelectItem>
                    <SelectItem value="April">April</SelectItem>
                    <SelectItem value="May">May</SelectItem>
                    <SelectItem value="June">June</SelectItem>
                    <SelectItem value="July">July</SelectItem>
                    <SelectItem value="August">August</SelectItem>
                    <SelectItem value="September">September</SelectItem>
                    <SelectItem value="October">October</SelectItem>
                    <SelectItem value="November">November</SelectItem>
                    <SelectItem value="December">December</SelectItem>
                  </SelectContent>
                </Select>
              </div>
              <div>
                <Label htmlFor="expiryYear" className="text-sm font-medium text-playli-secondary">
                  Expiry Year
                </Label>
                <Select value={formData.expiryYear} onValueChange={(value) => setFormData({...formData, expiryYear: value})}>
                  <SelectTrigger className="bg-playli-primary-dark  border-gray-600 text-white">
                    <SelectValue placeholder="2026" />
                  </SelectTrigger>
                  <SelectContent className="bg-playli-primary-dark  border-gray-600">
                    <SelectItem value="2024">2024</SelectItem>
                    <SelectItem value="2025">2025</SelectItem>
                    <SelectItem value="2026">2026</SelectItem>
                    <SelectItem value="2027">2027</SelectItem>
                    <SelectItem value="2028">2028</SelectItem>
                    <SelectItem value="2029">2029</SelectItem>
                    <SelectItem value="2030">2030</SelectItem>
                  </SelectContent>
                </Select>
              </div>
            </div>

            <div className="grid grid-cols-2 gap-4">
              <div>
                <Label htmlFor="country" className="text-sm font-medium text-playli-secondary">
                  Country
                </Label>
                <Select value={formData.country} onValueChange={(value) => setFormData({...formData, country: value})}>
                  <SelectTrigger className="bg-playli-primary-dark  border-gray-600 text-white">
                    <SelectValue placeholder="France" />
                  </SelectTrigger>
                  <SelectContent className="bg-playli-primary-dark  border-gray-600">
                    <SelectItem value="France">France</SelectItem>
                    <SelectItem value="United States">United States</SelectItem>
                    <SelectItem value="United Kingdom">United Kingdom</SelectItem>
                    <SelectItem value="Germany">Germany</SelectItem>
                    <SelectItem value="Spain">Spain</SelectItem>
                    <SelectItem value="Italy">Italy</SelectItem>
                  </SelectContent>
                </Select>
              </div>
              <div>
                <Label htmlFor="zipcode" className="text-sm font-medium text-playli-secondary">
                  Zipcode
                </Label>
                <Input
                  id="zipcode"
                  value={formData.zipcode}
                  onChange={(e) => setFormData({...formData, zipcode: e.target.value})}
                  className="bg-playli-primary-dark  border-gray-600 text-white placeholder-gray-400"
                  placeholder="0000"
                />
              </div>
            </div>
          </div>
        )}

        {paymentMethod === 'paypal' && (
          <div className="text-center py-8">
            {/* <div className="text-blue-400 text-2xl font-bold mb-4">PayPal</div>
            <p className="text-playli-secondary">
              You will be redirected to PayPal to complete your payment.
            </p> */}
          </div>
        )}

        <div className="flex justify-end">
          <Button
            onClick={handleSave}
            className="bg-playli-accent hover:bg-playli-accent/80 text-playli-primary  text-white font-semibold px-8"
          >
            Save Changes
          </Button>
        </div>
      </CardContent>
    </Card>
  );
}