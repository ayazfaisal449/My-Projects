
import { useState } from "react";
import { Link,useLocation } from "wouter"; // Assuming wouter for navigation
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Eye, EyeOff } from "lucide-react"; // Assuming lucide-react for icons
import authBgImage from "../assets/login.png";
function Login() {
    const [, setLocation] = useLocation();
  const [formData, setFormData] = useState({ email: "", password: "" });
  const [showPassword, setShowPassword] = useState(false);

  const handleSubmit = (e:any) => {
    e.preventDefault();
    // Add login logic here
    console.log("Login submitted", formData);
     setLocation("/dashboard");
  };

  const handleInputChange = (field: string, value: string) => {
    setFormData((prev) => ({ ...prev, [field]: value }));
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
     <div className="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-12 relative z-10">
        <div className="w-full max-w-md">
          {/* Logo */}
          <div className="mb-8">
            <div className="flex items-center space-x-2">
              <div className="w-8 h-8 bg-emerald-500 rounded-lg flex items-center justify-center">
                <span className="text-white font-bold text-sm">▶</span>
              </div>
              <span className="text-2xl font-bold text-emerald-400">Playli</span>
            </div>
            <p className="text-slate-400 text-sm mt-1">Join. Play. Belong.</p>
          </div>

          {/* Welcome Message */}
          <div className="mb-8">
            <h1 className="text-3xl font-bold text-slate-50 mb-2">Hello Everyone !</h1>
            <p className="text-slate-400">Sign in to your account.</p>
          </div>

          {/* Login Form */}
          <form onSubmit={handleSubmit} className="space-y-6">
            <div>
              <Label className="text-slate-300 text-sm font-medium">Email Address</Label>
              <Input
                type="email"
                value={formData.email}
                onChange={(e) => handleInputChange("email", e.target.value)}
                placeholder="Enter"
                className="mt-2 bg-slate-700 border-slate-600 text-slate-50 placeholder-slate-400 focus:ring-emerald-500 focus:border-emerald-500 w-full"
                required
              />
            </div>

            <div>
              <Label className="text-slate-300 text-sm font-medium">Password</Label>
              <div className="relative mt-2">
                <Input
                  type={showPassword ? "text" : "password"}
                  value={formData.password}
                  onChange={(e) => handleInputChange("password", e.target.value)}
                  placeholder="Enter"
                  className="bg-slate-700 border-slate-600 text-slate-50 placeholder-slate-400 focus:ring-emerald-500 focus:border-emerald-500 pr-10 w-full"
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

            <div className="flex justify-end">
              <Link href="/forgot-password" className="text-emerald-400 hover:text-emerald-300 text-sm transition-colors">
                Forgot Password?
              </Link>
            </div>

            <Button
              type="submit"
              className="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-3 text-lg font-medium"
            >
              Sign In
            </Button>
          </form>
        </div>
      </div>

      {/* Right side - Background with Sports Theme */}
      <div className="hidden lg:block lg:w-1/2 relative bg-gradient-to-br from-slate-800 to-slate-900">
        {/* Geometric accents */}
        <div className="absolute bottom-0 left-0 w-32 h-32">
          <svg viewBox="0 0 200 200" className="w-full h-full text-emerald-500/20">
            <path d="M0 50 L0 200 L150 200 Z" fill="currentColor" />
          </svg>
        </div>
      </div>
    </div>
    </div>
  );
}

export default Login;