import { useState } from "react";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";
import { Textarea } from "@/components/ui/textarea";
import { ArrowLeft, Upload } from "lucide-react";

interface CreateTeamFormProps {
  onBack: () => void;
  onCreateTeam: (teamData: any) => void;
}

export function CreateTeamForm({ onBack, onCreateTeam }: CreateTeamFormProps) {
  const [formData, setFormData] = useState({
    teamName: "",
    ageRange: "",
    sportsType: "",
    totalUsers: "",
    teamLogo: null,
    home: "",
    description: "",
    teamsType: "",
    upcomingEvents: ""
  });

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault();
    onCreateTeam(formData);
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
        <h2 className="text-xl font-semibold text-white font-poppins">Create Team</h2>
      </div>

      <form onSubmit={handleSubmit} className="space-y-6">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
              Team Name
            </label>
            <Input
              placeholder="Enter"
              value={formData.teamName}
              onChange={(e) => setFormData({...formData, teamName: e.target.value})}
              className="bg-playli-primary-dark border border-gray-600 text-white placeholder:text-playli-secondary"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
              Age Range
            </label>
            <Select value={formData.ageRange} onValueChange={(value) => setFormData({...formData, ageRange: value})}>
              <SelectTrigger className="bg-playli-primary-dark border border-gray-600 text-white">
                <SelectValue placeholder="Select" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="18-25">18-25</SelectItem>
                <SelectItem value="26-35">26-35</SelectItem>
                <SelectItem value="36-45">36-45</SelectItem>
                <SelectItem value="46+">46+</SelectItem>
              </SelectContent>
            </Select>
          </div>

          <div>
            <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
              Sports Type
            </label>
            <Select value={formData.sportsType} onValueChange={(value) => setFormData({...formData, sportsType: value})}>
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
        </div>

        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
              Total Users Required
            </label>
            <Input
              placeholder="Enter"
              type="number"
              value={formData.totalUsers}
              onChange={(e) => setFormData({...formData, totalUsers: e.target.value})}
              className="bg-playli-primary-dark border border-gray-600 text-white placeholder:text-playli-secondary"
            />
          </div>

          <div>
            <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
              Team Logo
            </label>
            <div className="flex items-center space-x-2">
              <Button
                type="button"
                variant="outline"
                className="bg-playli-primary-dark w-full border border-gray-600 text-playli-secondary hover:bg-gray-700"
              >
                <Upload className="h-4 w-4 mr-2" />
                Upload
              </Button>
            </div>
          </div>

          <div>
            <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
              Home
            </label>
            <Input
              placeholder="Enter"
              value={formData.home}
              onChange={(e) => setFormData({...formData, home: e.target.value})}
              className="bg-playli-primary-dark border border-gray-600 text-white placeholder:text-playli-secondary"
            />
          </div>
        </div>

        <div>
          <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
            Description
          </label>
          <Textarea
            placeholder="Enter"
            rows={4}
            value={formData.description}
            onChange={(e) => setFormData({...formData, description: e.target.value})}
            className="bg-playli-primary-dark border border-gray-600 text-white placeholder:text-playli-secondary resize-none"
          />
        </div>

        <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
         <div>
            <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
           Team Type
            </label>
            <Select value={formData.teamsType} onValueChange={(value) => setFormData({...formData, teamsType: value})}>
              <SelectTrigger className="bg-playli-primary-dark border border-gray-600 text-white">
                <SelectValue placeholder="Select" />
              </SelectTrigger>
              <SelectContent>
                <SelectItem value="public">Public</SelectItem>
                <SelectItem value="semi-public">Semi Public</SelectItem>
                
              </SelectContent>
            </Select>
          </div>
          <div>
            <label className="block text-sm font-medium text-playli-secondary mb-2 font-poppins">
              Set Upcoming Events
            </label>
            <Input
              placeholder="Enter"
              value={formData.upcomingEvents}
              onChange={(e) => setFormData({...formData, upcomingEvents: e.target.value})}
              className="bg-playli-primary-dark border border-gray-600 text-white placeholder:text-playli-secondary"
            />
          </div>
        </div>

        <div className="flex justify-end">
          <Button
            type="submit"
            className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary font-medium px-8 py-2 rounded-lg font-poppins"
          >
            Add
          </Button>
        </div>
      </form>
    </div>
  );
}