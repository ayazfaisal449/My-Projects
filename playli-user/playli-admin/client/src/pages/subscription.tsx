
import { Button } from "@/components/ui/button";
import { subscriptionPlans } from "@/data/static-data";
import { useState } from "react";

import { Camera, User as UserIcon, Lock, Crown, Eye, EyeOff, Edit, Trash2 } from "lucide-react";
import { Form, FormControl, FormField, FormItem, FormLabel, FormMessage } from "@/components/ui/form";
import { useToast } from "@/hooks/use-toast";
import AddSubscriptionModal from "@/components/modals/AddSubscriptionModal";
import { apiRequest } from "@/lib/queryClient";
import type { User, Subscription } from "@shared/schema";
import { cn } from "@/lib/utils";
export default function Subscription() {
  const [showAddModal, setShowAddModal] = useState(false);

  return (
    <>
      <div className="bg-slate-800 rounded-xl border border-slate-700 p-6">
        <div className="flex items-center justify-between mb-6">
          <h3 className="text-xl font-bold text-slate-50">Subscription</h3>
          <Button 
            onClick={() => setShowAddModal(true)}
            className="bg-emerald-500 hover:bg-emerald-600 text-white"
          >
            Add Subscription Plan
          </Button>
        </div>
        
        <div className="overflow-x-auto">
          <table className="w-full">
            <thead className="bg-slate-750 border-b border-slate-600">
              <tr>
                <th className="text-left py-4 px-6 text-slate-300 font-medium">Plan Name</th>
                <th className="text-left py-4 px-6 text-slate-300 font-medium">Features</th>
                <th className="text-left py-4 px-6 text-slate-300 font-medium">Price</th>
                <th className="text-left py-4 px-6 text-slate-300 font-medium">Action</th>
              </tr>
            </thead>
            <tbody className="divide-y divide-slate-700">
              {subscriptionPlans.map((plan:any) => (
                <tr key={plan.id} className="hover:bg-slate-750 transition-colors">
                  <td className="py-4 px-6 text-slate-300">{plan.planName}</td>
                  <td className="py-4 px-6 text-slate-300">{plan.features}</td>
                  <td className="py-4 px-6 text-slate-300">{plan.price}</td>
                  <td className="py-4 px-6">
                    <div className="flex items-center space-x-2">
                      <button className="text-playli-blue hover:text-blue-300 transition-colors">
                        <Eye size={16} />
                      </button>
                      <button className="text-red-400 hover:text-red-300 transition-colors">
                        <Trash2 size={16} />
                      </button>
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </div>

      {showAddModal && (
        <AddSubscriptionModal onClose={() => setShowAddModal(false)} isOpen={false} />
      )}
    </>
  );
}
