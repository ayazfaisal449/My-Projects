import { Button } from "@/components/ui/button";
import { Link } from "wouter";
import authBgImage from "../assets/forgot-password.png";
export default function PasswordResetSuccess() {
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
          <h1 className="text-3xl font-bold text-slate-50 mb-4">Password Reset</h1>
          <p className="text-slate-400">Your password has been successfully reset.</p>
        </div>

        {/* Continue Button */}
        <Link href="/login">
          <Button className="w-full bg-emerald-500 hover:bg-emerald-600 text-white py-3 text-lg font-medium">
            Continue
          </Button>
        </Link>
      </div>
    </div>
    </div>
  );
}