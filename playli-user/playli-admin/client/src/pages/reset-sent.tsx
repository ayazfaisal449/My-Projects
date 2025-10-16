import { useState } from "react";
import { Eye, EyeOff } from "lucide-react";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Link, useLocation } from "wouter";
import authBgImage from "../assets/forgot-password.png";
export default function ResetSent() {
  const [, setLocation] = useLocation();
  const [showPassword, setShowPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);
  const [formData, setFormData] = useState({
    password: "",
    confirmPassword: ""
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    // Handle password reset logic here
    console.log("Password reset submitted:", formData);
    setLocation("/password-reset-success");
  };

  const handleInputChange = (field: string, value: string) => {
    setFormData(prev => ({ ...prev, [field]: value }));
  };

  return (
  <div className="min-h-screen relative">
      {/* Athletic background with overlay */}
      <div 
        className="absolute inset-0 bg-cover bg-center auth-bg" 
        style={{
          backgroundImage: `url(${authBgImage})`
        }}
      />

    <div className="relative z-10 min-h-screen flex items-center justify-center p-4">

      <div className="w-full max-w-md z-10">
        {/* Logo */}
        <div className="mb-8 text-center">
          <div className="flex items-center justify-center space-x-2 mb-2">
            <div className="w-8 h-8 bg-emerald-500 rounded-lg flex items-center justify-center">
              <span className="text-white font-bold text-sm">▶</span>
            </div>
            <span className="text-2xl font-bold text-emerald-400">Playli</span>
          </div>
          <p className="text-slate-400 text-sm">Join. Play. Belong.</p>
        </div>

        {/* Content */}
        <div className="text-center mb-8">
          <h1 className="text-3xl font-bold text-slate-50 mb-4">Request Sent Successfully!</h1>
          <p className="text-slate-400">Reset your Password.</p>
        </div>

        {/* Form */}
        <form onSubmit={handleSubmit} className="space-y-6">
          <div>
            <Label className="text-slate-300 text-sm font-medium">Password</Label>
            <div className="relative mt-2">
              <Input
                type={showPassword ? "text" : "password"}
                value={formData.password}
                onChange={(e) => handleInputChange("password", e.target.value)}
                placeholder="Enter"
                className="bg-slate-700 border-slate-600 text-slate-50 placeholder-slate-400 focus:ring-emerald-500 focus:border-emerald-500 pr-10"
                required
              />
              <button
                type="button"
                onClick={() => setShowPassword(!showPassword)}
                className="absolute right-3 top-3 text-slate-400 hover:text-slate-300"
              >
                {showPassword ? <EyeOff size={16} /> : <Eye size={16} />}
              </button>
            </div>
          </div>

          <div>
            <Label className="text-slate-300 text-sm font-medium">Confirm Password</Label>
            <div className="relative mt-2">
              <Input
                type={showConfirmPassword ? "text" : "password"}
                value={formData.confirmPassword}
                onChange={(e) => handleInputChange("confirmPassword", e.target.value)}
                placeholder="Enter"
                className="bg-slate-700 border-slate-600 text-slate-50 placeholder-slate-400 focus:ring-emerald-500 focus:border-emerald-500 pr-10"
                required
              />
              <button
                type="button"
                onClick={() => setShowConfirmPassword(!showConfirmPassword)}
                className="absolute right-3 top-3 text-slate-400 hover:text-slate-300"
              >
                {showConfirmPassword ? <EyeOff size={16} /> : <Eye size={16} />}
              </button>
            </div>
          </div>

          <Button 
            type="submit" 
            className="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-3 text-lg font-medium"
          >
            Update Password
          </Button>

          <div className="text-center">
            <Link href="/login" className="text-emerald-400 hover:text-emerald-300 text-sm transition-colors">
              Back to Login
            </Link>
          </div>
        </form>
      </div>
    </div>
    </div>
  );
}