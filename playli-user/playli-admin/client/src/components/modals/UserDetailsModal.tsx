import { Dialog, DialogContent, DialogHeader, DialogTitle } from "@/components/ui/dialog";
import { Avatar, AvatarFallback, AvatarImage } from "@/components/ui/avatar";
import { Label } from "@/components/ui/label";
import type { User } from "@shared/schema";

interface UserDetailsModalProps {
  user: User | null;
  isOpen: boolean;
  onClose: () => void;
}

export default function UserDetailsModal({ user, isOpen, onClose }: UserDetailsModalProps) {
  if (!user) return null;

  return (
    <Dialog open={isOpen} onOpenChange={onClose}>
      <DialogContent className="sm:max-w-2xl h-[450px] bg-[#112032] border-gray-700 flex flex-col p-0 rounded-lg shadow-lg overflow-hidden">
        <DialogHeader className="p-4 border-b border-gray-700">
          <DialogTitle className="text-xl font-semibold text-white">User Details : E - 1234</DialogTitle>
        </DialogHeader>
      
        
        <div className="flex-1 p-4 overflow-y-auto space-y-6">
          <div className="flex items-center space-x-4">
            <Avatar className="w-20 h-20">
              <AvatarImage src={user.avatar || undefined} alt={user.fullName} />
              <AvatarFallback className="bg-gray-600 text-lg">
                {user.fullName.split(' ').map(n => n[0]).join('')}
              </AvatarFallback>
            </Avatar>
            <div>
              <h3 className="text-xl font-semibold text-white">{user.fullName}</h3>
              {/* <p className="text-gray-400 capitalize">{user.role}</p> */}
              <p className="text-gray-400 text-sm">{user.email}</p>
            </div>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
              <Label className="text-white font-medium">Sports Type :</Label>
              <p className=" text-gray-400 text-sm">{user.username}</p>
            </div>
            <div>
              <Label className="text-white font-medium">Remaining Time :</Label>
              <p className=" text-gray-400 text-sm">{user.gender || 'Not specified'}</p>
            </div>
            <div>
              <Label className="text-white font-medium">Payment Type:</Label>
              <p className=" text-gray-400 text-sm">{user.phoneNumber || 'Not provided'}</p>
            </div>
            <div>
              <Label className="text-white font-medium">Skill Level :</Label>
              <p className=" text-gray-400 text-sm">{user.dateOfBirth || 'Not provided'}</p>
            </div>
            <div className="md:col-span-2">
              <Label className="text-white font-medium">Address</Label>
              <p className=" text-gray-400 text-sm">
                {[user.address, user.city, user.state, user.zipcode]
                  .filter(Boolean)
                  .join(', ') || 'Not provided'}
              </p>
            </div>
           
          </div>
        </div>
      </DialogContent>
    </Dialog>
  );
}
