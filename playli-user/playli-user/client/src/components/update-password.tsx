import { useState } from "react";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Eye, EyeOff } from "lucide-react";

export function UpdatePassword() {
  const [showPasswords, setShowPasswords] = useState({
    current: false,
    new: false,
    confirm: false
  });

  const [formData, setFormData] = useState({
    currentPassword: '',
    newPassword: '',
    confirmPassword: ''
  });

  const togglePasswordVisibility = (field: 'current' | 'new' | 'confirm') => {
    setShowPasswords(prev => ({
      ...prev,
      [field]: !prev[field]
    }));
  };

  const handleSave = () => {
    // Save logic here
    console.log('Saving password...');
  };

  return (
    <Card className="bg-playli-primary-dark border-gray-700">
      <CardHeader>
        <CardTitle className="text-xl font-semibold text-white font-poppins">
          Update Password
        </CardTitle>
      </CardHeader>
      <CardContent className="space-y-6">
        <div>
          <Label htmlFor="currentPassword" className="text-sm font-medium text-playli-secondary">
            Current password :
          </Label>
          <div className="relative">
            <Input
              id="currentPassword"
              type={showPasswords.current ? "text" : "password"}
              value={formData.currentPassword}
              onChange={(e) => setFormData({...formData, currentPassword: e.target.value})}
              className="bg-playli-primary-dark border-gray-600 text-white placeholder-gray-400 pr-10"
              placeholder="••••••••••••"
            />
            <Button
              type="button"
              variant="ghost"
              size="sm"
              className="absolute right-0 top-0 h-full px-3 py-2 hover:bg-transparent"
              onClick={() => togglePasswordVisibility('current')}
            >
              {showPasswords.current ? (
                <EyeOff className="h-4 w-4 text-playli-secondary" />
              ) : (
                <Eye className="h-4 w-4 text-playli-secondary" />
              )}
            </Button>
          </div>
        </div>

        <div>
          <Label htmlFor="newPassword" className="text-sm font-medium text-playli-secondary">
            New Password :
          </Label>
          <div className="relative">
            <Input
              id="newPassword"
              type={showPasswords.new ? "text" : "password"}
              value={formData.newPassword}
              onChange={(e) => setFormData({...formData, newPassword: e.target.value})}
              className="bg-playli-primary-dark  border-gray-600 text-white placeholder-gray-400 pr-10"
              placeholder="••••••••••••"
            />
            <Button
              type="button"
              variant="ghost"
              size="sm"
              className="absolute right-0 top-0 h-full px-3 py-2 hover:bg-transparent"
              onClick={() => togglePasswordVisibility('new')}
            >
              {showPasswords.new ? (
                <EyeOff className="h-4 w-4 text-playli-secondary" />
              ) : (
                <Eye className="h-4 w-4 text-playli-secondary" />
              )}
            </Button>
          </div>
        </div>

        <div>
          <Label htmlFor="confirmPassword" className="text-sm font-medium text-playli-secondary">
            Confirm New Password :
          </Label>
          <div className="relative">
            <Input
              id="confirmPassword"
              type={showPasswords.confirm ? "text" : "password"}
              value={formData.confirmPassword}
              onChange={(e) => setFormData({...formData, confirmPassword: e.target.value})}
              className="bg-playli-primary-dark border-gray-600 text-white placeholder-gray-400 pr-10"
              placeholder="••••••••••••"
            />
            <Button
              type="button"
              variant="ghost"
              size="sm"
              className="absolute right-0 top-0 h-full px-3 py-2 hover:bg-transparent"
              onClick={() => togglePasswordVisibility('confirm')}
            >
              {showPasswords.confirm ? (
                <EyeOff className="h-4 w-4 text-playli-secondary" />
              ) : (
                <Eye className="h-4 w-4 text-playli-secondary" />
              )}
            </Button>
          </div>
        </div>

        <div className="bg-playli-secondary/30 p-4 rounded-lg">
          <h4 className="text-sm font-medium text-white mb-2">Password requirements</h4>
          <p className="text-xs text-playli-secondary mb-2">Please follow this guide for a strong password:</p>
          <ul className="text-xs text-playli-secondary space-y-1">
            <li>One special characters</li>
            <li>Min 8 characters</li>
            <li>One number (2 are recommended)</li>
            <li>Change it often</li>
          </ul>
        </div>

        <div className="flex justify-end">
          <Button
            onClick={handleSave}
            className="bg-playli-accent hover:bg-playli-accent/80 text-white font-semibold px-8"
          >
            Save Changes
          </Button>
        </div>
      </CardContent>
    </Card>
  );
}