import { useState } from "react";
import { Edit } from "lucide-react";
import { userProfile } from "@/data/static-data";
import EditProfileModal from "@/components/modals/EditProfileModal";
// import EditProfileModal from "./edit-profile-modal";

export default function ProfileInformation() {
  const [showEditModal, setShowEditModal] = useState(false);

  return (
    <>
      <div className="bg-slate-800 rounded-xl border border-slate-700 p-6">
        <div className="flex items-center justify-between mb-6">
          <h2 className="text-xl font-bold text-slate-50">Profile Information</h2>
          <button 
            onClick={() => setShowEditModal(true)}
            className="text-emerald-400 hover:text-emerald-300 transition-colors"
          >
            <Edit size={20} />
          </button>
        </div>
        
        <div className="grid grid-cols-3 gap-6">
          <div>
            <label className="block text-slate-300 text-sm font-medium mb-2">Full Name :</label>
            <p className="text-slate-50">{userProfile.fullName}</p>
          </div>
          <div>
            <label className="block text-slate-300 text-sm font-medium mb-2">Email :</label>
            <p className="text-slate-50">{userProfile.email}</p>
          </div>
          <div>
            <label className="block text-slate-300 text-sm font-medium mb-2">Gender :</label>
            <p className="text-slate-50">{userProfile.gender}</p>
          </div>
          <div>
            <label className="block text-slate-300 text-sm font-medium mb-2">Phone Number :</label>
            <p className="text-slate-50">{userProfile.phoneNumber}</p>
          </div>
          <div>
            <label className="block text-slate-300 text-sm font-medium mb-2">Date of Birth :</label>
            <p className="text-slate-50">{userProfile.dateOfBirth}</p>
          </div>
          <div>
            <label className="block text-slate-300 text-sm font-medium mb-2">Address :</label>
            <p className="text-slate-50">{userProfile.address}</p>
          </div>
        </div>
      </div>

      {/* {showEditModal && (
        <EditProfileModal onClose={() => setShowEditModal(false)} />
      )} */}
    </>
  );
}
