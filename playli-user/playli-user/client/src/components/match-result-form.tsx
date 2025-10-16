import { useState } from "react";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { ArrowLeft } from "lucide-react";

interface MatchResultFormProps {
  onBack: () => void;
  team: any;
  onSave: (data: any) => void;
}

export function MatchResultForm({ onBack, team, onSave }: MatchResultFormProps) {
  const [formData, setFormData] = useState({
    opponentTeam: "",
    opponentScore: "",
    yourScore: "",
    matchDate: "",
    matchTime: ""
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    onSave(formData);
  };

  return (
    <div className="bg-playli-primary-dark rounded-lg p-6">
      <div className="flex items-center mb-6">
        <Button
          variant="ghost"
          onClick={onBack}
          className="text-white hover:bg-playli-primary-dark mr-4 p-2"
        >
          <ArrowLeft className="h-5 w-5" />
        </Button>
        <div className="flex items-center space-x-4">
          <img 
            src={team?.image || "https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=64&h=64"}
            alt={team?.name}
            className="w-16 h-16 rounded-lg object-cover"
          />
          <div>
            <h2 className="text-xl font-semibold text-white font-poppins">{team?.name || "Alex's Hoopers"}</h2>
            <p className="text-playli-secondary font-poppins">{team?.sport || "Basketball Team"}</p>
          </div>
        </div>
      </div>

      <form onSubmit={handleSubmit} className="space-y-6">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
              Opponent Team :
            </label>
            <Input
              placeholder="Enter"
              value={formData.opponentTeam}
              onChange={(e) => setFormData({...formData, opponentTeam: e.target.value})}
              className="bg-playli-primary-dark border border-gray-600 text-white placeholder:text-playli-secondary"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
              Opponent Team Score :
            </label>
            <Input
              placeholder="Enter"
              type="number"
              value={formData.opponentScore}
              onChange={(e) => setFormData({...formData, opponentScore: e.target.value})}
              className="bg-playli-primary-dark border border-gray-600 text-white placeholder:text-playli-secondary"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
              Your team Score :
            </label>
            <Input
              placeholder="Enter"
              type="number"
              value={formData.yourScore}
              onChange={(e) => setFormData({...formData, yourScore: e.target.value})}
              className="bg-playli-primary-dark border border-gray-600 text-white placeholder:text-playli-secondary"
            />
          </div>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
              Match Date :
            </label>
            <Input
              type="date"
              value={formData.matchDate}
              onChange={(e) => setFormData({...formData, matchDate: e.target.value})}
              className="bg-playli-primary-dark border border-gray-600 text-white placeholder:text-playli-secondary"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
              Match Time :
            </label>
            <Input
              type="time"
              value={formData.matchTime}
              onChange={(e) => setFormData({...formData, matchTime: e.target.value})}
              className="bg-playli-primary-dark border border-gray-600 text-white placeholder:text-playli-secondary"
            />
          </div>
        </div>

        <div className="flex justify-end">
          <Button
            type="submit"
            className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary font-medium px-8 py-2 rounded-lg font-poppins"
          >
            Save
          </Button>
        </div>
      </form>
    </div>
  );
}