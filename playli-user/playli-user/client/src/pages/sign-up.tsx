import { useState } from "react";
import { Link, useLocation } from "wouter"; // Assuming wouter for navigation
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Eye, EyeOff } from "lucide-react"; // Assuming lucide-react for icons
import authBgImage from "../assets/login.png";
import {
  Select,
  SelectContent,
  SelectItem,
  SelectTrigger,
  SelectValue,
} from "@/components/ui/select";
import logo from "../assets/Logo.svg";
import { Checkbox } from "@radix-ui/react-checkbox";
function SignUp() {
  const [formData, setFormData] = useState({
    eventName: "",
    sportsType: "",
    requiredUsers: "",
    location: "",
    city: "",
    country: "",
    state: "",
    zipcode: "",
    ageRange: "",
    startDate: "",
    endDate: "",
    eventTime: "",
    gender: "",
    eventType: "",
    team: "",
    email: "",
    sportsOptions:"",
    password: "",
  });
  const [, setLocation] = useLocation();
  const [showCurrentPassword, setShowCurrentPassword] = useState(false);
  const [showNewPassword, setShowNewPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);

  const [currentPassword, setCurrentPassword] = useState("");
  const [newPassword, setNewPassword] = useState("");
  const [confirmPassword, setConfirmPassword] = useState("");

  const [showPassword, setShowPassword] = useState(false);
  const sportsOptions = [
    "Intermediate",
    "Beginner",
    "Pro",
 
  ];

  const ageRanges = ["18 - 20", "21 - 23", "24 - 26"];
  const genders = ["Male", "Female"];
  const eventTypes = ["Private", "Public"];
  const teams = ["Thunder Strikers", "Alex Hopers"];
  const handleSubmit = (e: any) => {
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
          backgroundImage: `url(${authBgImage})`,
        }}
      />

      <div className="relative z-10 min-h-screen flex items-center justify-center p-4">
        <div className="w-full lg:w-1/2 flex items-center justify-center p-8 lg:p-12 relative z-10">
          <div className="w-full max-w-md">
            {/* Logo */}
            <div className="mb-8">
              <div className="flex items-center space-x-2">
                <img src={logo} alt="Playli for Logo" className="" />
              </div>
            </div>

            {/* Welcome Message */}
            <div className="mb-8">
              <h1 className="text-3xl font-bold text-slate-50 mb-2">
                Hello Everyone !
              </h1>
              <p className="text-slate-400">
                Let's get started by signing up to your account.
              </p>
            </div>

            {/* Login Form */}
            <form onSubmit={handleSubmit} className="space-y-6">
              <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2  xl:grid-cols-2 gap-6">
                <div>
                  <Label className="text-slate-300 text-sm font-medium">
                    Email Address
                  </Label>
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
                  <Label className="text-slate-300 text-sm font-medium">
                    Email Address
                  </Label>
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
                  <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                    Skill Level
                  </Label>
                  <Select
                    value={formData.sportsOptions}
                    onValueChange={(value) =>
                      setFormData((prev) => ({ ...prev, sportsOptions: value }))
                    }
                  >
                    <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                      <SelectValue placeholder="Select" />
                    </SelectTrigger>
                    <SelectContent className="bg-playli-primary-dark border-gray-600">
                      {sportsOptions.map((sportsOptions) => (
                        <SelectItem
                          key={sportsOptions}
                          value={sportsOptions}
                          className="text-white"
                        >
                          {sportsOptions}
                        </SelectItem>
                      ))}
                    </SelectContent>
                  </Select>
                </div>
                <div>
                  <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                    Gender
                  </Label>
                  <Select
                    value={formData.gender}
                    onValueChange={(value) =>
                      setFormData((prev) => ({ ...prev, gender: value }))
                    }
                  >
                    <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                      <SelectValue placeholder="Select" />
                    </SelectTrigger>
                    <SelectContent className="bg-playli-primary-dark border-gray-600">
                      {genders.map((gender) => (
                        <SelectItem
                          key={gender}
                          value={gender}
                          className="text-white"
                        >
                          {gender}
                        </SelectItem>
                      ))}
                    </SelectContent>
                  </Select>
                </div>
                <div>
                  <Label className="block text-sm font-medium text-white mb-2 font-poppins">
                    Age Range
                  </Label>
                  <Select
                    value={formData.ageRange}
                    onValueChange={(value) =>
                      setFormData((prev) => ({ ...prev, ageRange: value }))
                    }
                  >
                    <SelectTrigger className="w-full bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-3 text-white focus:border-playli-accent">
                      <SelectValue placeholder="Select" />
                    </SelectTrigger>
                    <SelectContent className="bg-playli-primary-dark border-gray-600">
                      {ageRanges.map((range) => (
                        <SelectItem
                          key={range}
                          value={range}
                          className="text-white"
                        >
                          {range}
                        </SelectItem>
                      ))}
                    </SelectContent>
                  </Select>
                </div>
                <div>
                  <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
                    Sports Type
                  </label>
                  <Select
                    value={formData.sportsType}
                    onValueChange={(value) =>
                      setFormData({ ...formData, sportsType: value })
                    }
                  >
                    <SelectTrigger className="bg-playli-primary-dark border border-gray-600 text-white">
                      <SelectValue placeholder="Select" />
                    </SelectTrigger>
                    <SelectContent>
                      <SelectItem value="football">Football</SelectItem>
                      <SelectItem value="basketball">Basketball</SelectItem>
                      <SelectItem value="hockey">Hockey</SelectItem>
                      <SelectItem value="volleyball">Volleyball</SelectItem>
                      <SelectItem value="tennis">Tennis</SelectItem>
                      <SelectItem value="cricket">Cricket</SelectItem>
                    </SelectContent>
                  </Select>
                </div>
                <div>
                  <Label className="text-slate-300 text-sm font-medium">
                    {" "}
                    Password :
                  </Label>
                  <div className="relative mt-2">
                    <Input
                      type={showNewPassword ? "text" : "password"}
                      value={newPassword}
                      onChange={(e) => setNewPassword(e.target.value)}
                      placeholder="............"
                      className="bg-slate-700 border-slate-600 text-slate-50 pr-10 focus:ring-emerald-500"
                    />
                    <button
                      type="button"
                      onClick={() => setShowNewPassword(!showNewPassword)}
                      className="absolute right-3 top-3 text-slate-400 hover:text-slate-300"
                    >
                      {showNewPassword ? (
                        <EyeOff size={16} />
                      ) : (
                        <Eye size={16} />
                      )}
                    </button>
                  </div>
                </div>

                <div>
                  <Label className="text-slate-300 text-sm font-medium">
                    Confirm Password :
                  </Label>
                  <div className="relative mt-2">
                    <Input
                      type={showConfirmPassword ? "text" : "password"}
                      value={confirmPassword}
                      onChange={(e) => setConfirmPassword(e.target.value)}
                      placeholder="............"
                      className="bg-slate-700 border-slate-600 text-slate-50 pr-10 focus:ring-emerald-500"
                    />
                    <button
                      type="button"
                      onClick={() =>
                        setShowConfirmPassword(!showConfirmPassword)
                      }
                      className="absolute right-3 top-3 text-slate-400 hover:text-slate-300"
                    >
                      {showConfirmPassword ? (
                        <EyeOff size={16} />
                      ) : (
                        <Eye size={16} />
                      )}
                    </button>
                  </div>
                </div>
              </div>
              <div className="flex justify-start">
                   <Checkbox/>  <Link
                  href="/forgot-password"
                  className="text-emerald-400 hover:text-emerald-300 text-sm transition-colors"
                >
            I Agree Terms & Conditions
                </Link>
              </div>

              <Button
                type="submit"
                className="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-3 text-lg font-medium"
              >
                Sign Up
              </Button>
              <div className="text-center">
                Already have an account?{" "}
                <Link
                  href="/login"
                  className="text-emerald-400 hover:text-emerald-300 text-sm transition-colors"
                >
                  Sign In
                </Link>
              </div>
            </form>
          </div>
        </div>

        {/* Right side - Background with Sports Theme */}
        <div className="hidden lg:block lg:w-1/2 relative bg-gradient-to-br from-slate-800 to-slate-900">
          {/* Geometric accents */}
          <div className="absolute bottom-0 left-0 w-32 h-32">
            <svg
              viewBox="0 0 200 200"
              className="w-full h-full text-emerald-500/20"
            >
              <path d="M0 50 L0 200 L150 200 Z" fill="currentColor" />
            </svg>
          </div>
        </div>
      </div>
    </div>
  );
}

export default SignUp;
