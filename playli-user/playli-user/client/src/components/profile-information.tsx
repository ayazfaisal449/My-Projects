import { useState } from "react";
import { Card, CardContent, CardHeader, CardTitle } from "@/components/ui/card";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Label } from "@/components/ui/label";
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from "@/components/ui/select";

interface ProfileInformationProps {
  user: {
    fullName: string;
    email: string;
    gender: string;
    skillsLevel: string;
    age: number;
    sportsType: string;
    address: string;
    city: string;
    state: string;
    zipcode: string;
  };
}

export function ProfileInformation({ user }: ProfileInformationProps) {
  const [isEditing, setIsEditing] = useState(false);
  const [formData, setFormData] = useState(user);

  const handleSave = () => {
    // Save logic here
    setIsEditing(false);
  };

  if (isEditing) {
    return (
      <Card className="bg-playli-primary-dark border-gray-700">
        <CardHeader>
          <CardTitle className="text-xl font-semibold text-white font-poppins">
            Edit Profile Information
          </CardTitle>
        </CardHeader>
        <CardContent className="space-y-6">
          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <Label htmlFor="fullName" className="text-sm font-medium text-playli-secondary">
                Full Name :
              </Label>
              <Input
                id="fullName"
                value={formData.fullName}
                onChange={(e) => setFormData({...formData, fullName: e.target.value})}
                className="bg-playli-primary-dark border-gray-600 text-white placeholder-gray-400"
                placeholder="Enter"
              />
            </div>
            <div>
              <Label htmlFor="email" className="text-sm font-medium text-playli-secondary">
                Email :
              </Label>
              <Input
                id="email"
                type="email"
                value={formData.email}
                onChange={(e) => setFormData({...formData, email: e.target.value})}
                className="bg-playli-primary-dark border-gray-600 text-white placeholder-gray-400"
                placeholder="Enter"
              />
            </div>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <Label htmlFor="gender" className="text-sm font-medium text-playli-secondary">
                Gender :
              </Label>
              <Select value={formData.gender} onValueChange={(value) => setFormData({...formData, gender: value})}>
                <SelectTrigger className="bg-playli-primary-dark border-gray-600 text-white">
                  <SelectValue placeholder="Select" />
                </SelectTrigger>
                <SelectContent className="bg-playli-primary-dark border-gray-600">
                  <SelectItem value="Male">Male</SelectItem>
                  <SelectItem value="Female">Female</SelectItem>
                  <SelectItem value="Other">Other</SelectItem>
                </SelectContent>
              </Select>
            </div>
            <div>
              <Label htmlFor="age" className="text-sm font-medium text-playli-secondary">
                Age :
              </Label>
              <Input
                id="age"
                type="number"
                value={formData.age}
                onChange={(e) => setFormData({...formData, age: parseInt(e.target.value)})}
                className="bg-playli-primary-dark border-gray-600 text-white placeholder-gray-400"
                placeholder="Enter"
              />
            </div>
          </div>

          <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <Label htmlFor="skillsLevel" className="text-sm font-medium text-playli-secondary">
                Skills Level :
              </Label>
              <Select value={formData.skillsLevel} onValueChange={(value) => setFormData({...formData, skillsLevel: value})}>
                <SelectTrigger className="bg-playli-primary-dark border-gray-600 text-white">
                  <SelectValue placeholder="Enter" />
                </SelectTrigger>
                <SelectContent className="bg-playli-primary-dark border-gray-600">
                  <SelectItem value="Beginner">Beginner</SelectItem>
                  <SelectItem value="Intermediate">Intermediate</SelectItem>
                  <SelectItem value="Advanced">Advanced</SelectItem>
                  <SelectItem value="Expert">Expert</SelectItem>
                </SelectContent>
              </Select>
            </div>
            <div>
              <Label htmlFor="sportsType" className="text-sm font-medium text-playli-secondary">
                Sports Type :
              </Label>
              <Select value={formData.sportsType} onValueChange={(value) => setFormData({...formData, sportsType: value})}>
                <SelectTrigger className="bg-playli-primary-dark border-gray-600 text-white">
                  <SelectValue placeholder="Enter" />
                </SelectTrigger>
                <SelectContent className="bg-playli-primary-dark border-gray-600">
                  <SelectItem value="Football">Football</SelectItem>
                  <SelectItem value="Basketball">Basketball</SelectItem>
                  <SelectItem value="Tennis">Tennis</SelectItem>
                  <SelectItem value="Cricket">Cricket</SelectItem>
                  <SelectItem value="Hockey">Hockey</SelectItem>
                </SelectContent>
              </Select>
            </div>
          </div>

          <div>
            <Label htmlFor="address" className="text-sm font-medium text-playli-secondary">
              Address :
            </Label>
            <Input
              id="address"
              value={formData.address}
              onChange={(e) => setFormData({...formData, address: e.target.value})}
              className="bg-playli-primary-dark border-gray-600 text-white placeholder-gray-400"
              placeholder="Enter"
            />
          </div>

          <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <Label htmlFor="city" className="text-sm font-medium text-playli-secondary">
                City :
              </Label>
              <Input
                id="city"
                value={formData.city}
                onChange={(e) => setFormData({...formData, city: e.target.value})}
                className="bg-playli-primary-dark border-gray-600 text-white placeholder-gray-400"
                placeholder="Enter"
              />
            </div>
            <div>
              <Label htmlFor="state" className="text-sm font-medium text-playli-secondary">
                State :
              </Label>
              <Input
                id="state"
                value={formData.state}
                onChange={(e) => setFormData({...formData, state: e.target.value})}
                className="bg-playli-primary-dark border-gray-600 text-white placeholder-gray-400"
                placeholder="Enter"
              />
            </div>
            <div>
              <Label htmlFor="zipcode" className="text-sm font-medium text-playli-secondary">
                Zipcode :
              </Label>
              <Input
                id="zipcode"
                value={formData.zipcode}
                onChange={(e) => setFormData({...formData, zipcode: e.target.value})}
                className="bg-playli-primary-dark border-gray-600 text-white placeholder-gray-400"
                placeholder="Enter"
              />
            </div>
          </div>

          <div className="flex justify-end">
            <Button
              onClick={handleSave}
              className="bg-playli-accent hover:bg-playli-accent/80 text-playli-primary font-semibold px-8"
            >
              Save Changes
            </Button>
          </div>
        </CardContent>
      </Card>
    );
  }

  return (
    <Card className="bg-playli-primary-dark border-gray-700">
      <CardHeader>
        <CardTitle className="text-xl font-semibold text-white font-poppins">
          Profile Information
        </CardTitle>
      </CardHeader>
      <CardContent className="space-y-6">
        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <Label className="text-sm font-medium text-playli-secondary">
              Full Name :
            </Label>
            <p className="text-white font-poppins mt-1">{user.fullName}</p>
          </div>
          <div>
            <Label className="text-sm font-medium text-playli-secondary">
              Email :
            </Label>
            <p className="text-white font-poppins mt-1">{user.email}</p>
          </div>
          <div>
            <Label className="text-sm font-medium text-playli-secondary">
              Gender :
            </Label>
            <p className="text-white font-poppins mt-1">{user.gender}</p>
          </div>
        </div>

        <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
          <div>
            <Label className="text-sm font-medium text-playli-secondary">
              Skills Level :
            </Label>
            <p className="text-white font-poppins mt-1">{user.skillsLevel}</p>
          </div>
          <div>
            <Label className="text-sm font-medium text-playli-secondary">
              Age :
            </Label>
            <p className="text-white font-poppins mt-1">{user.age}</p>
          </div>
          <div>
            <Label className="text-sm font-medium text-playli-secondary">
              Sports Type :
            </Label>
            <p className="text-white font-poppins mt-1">{user.sportsType}</p>
          </div>
        </div>

        <div>
          <Label className="text-sm font-medium text-playli-secondary">
            Address :
          </Label>
          <p className="text-white font-poppins mt-1">{user.address}</p>
        </div>

        <div className="flex justify-end">
          <Button
            onClick={() => setIsEditing(true)}
            className="bg-playli-accent hover:bg-playli-accent/80 text-playli-primary font-semibold px-8"
          >
            Edit Profile
          </Button>
        </div>
      </CardContent>
    </Card>
  );
}