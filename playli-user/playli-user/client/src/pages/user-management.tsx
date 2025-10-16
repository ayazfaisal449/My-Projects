import { useState } from "react";
import { Header } from "@/components/header";
import { FriendsSidebar } from "@/components/friends-sidebar";
import { HeroSection } from "@/components/hero-section";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Badge } from "@/components/ui/badge";
import {
  ArrowLeft,
  Search,
  Eye,
  MessageCircle,
  Settings,
  User,
  Plus,
  DeleteIcon,
  EditIcon,
} from "lucide-react";

interface UserManagementProps {
  onNotificationToggle?: () => void;
}

interface User {
  id: string;
  username: string;
  avatar: string;
  sportsType: string;
  email: string;
  age: number;
  gender: string;
  skillLevel: string;
}
export default function UserManagement({
  onNotificationToggle,
}: UserManagementProps) {
  const [searchQuery, setSearchQuery] = useState("");
  const [isMobileSidebarOpen, setIsMobileSidebarOpen] = useState(false);
  const [isFriendsSidebarOpen, setIsFriendsSidebarOpen] = useState(false);
  const [showAddUserForm, setShowAddUserForm] = useState(false);
  const [selectedUser, setSelectedUser] = useState<User | null>(null);
  const heroData = {
    date: "",
    title: "",
    subtitle: "User Management",
    backgroundImage:
      "https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&h=400",
  };
  const users: User[] = [
    {
      id: "U - 1234",
      username: "Francine Jackson",
      avatar:
        "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      sportsType: "Football",
      email: "francine@example.com",
      age: 24,
      gender: "Female",
      skillLevel: "Intermediate",
    },
    {
      id: "U - 1235",
      username: "Sandra Cooper",
      avatar:
        "https://images.unsplash.com/photo-1438761681033-6461ffad8d80?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      sportsType: "Basketball",
      email: "sandra@example.com",
      age: 28,
      gender: "Female",
      skillLevel: "Advanced",
    },
    {
      id: "U - 1236",
      username: "Marie Hayes",
      avatar:
        "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      sportsType: "Tennis",
      email: "marie@example.com",
      age: 22,
      gender: "Female",
      skillLevel: "Beginner",
    },
    {
      id: "U - 1237",
      username: "Alex Henderson",
      avatar:
        "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      sportsType: "Cricket",
      email: "alex@example.com",
      age: 26,
      gender: "Male",
      skillLevel: "Intermediate",
    },
    {
      id: "U - 1238",
      username: "Kyle Sanders",
      avatar:
        "https://images.unsplash.com/photo-1500648767791-00dcc994a43e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      sportsType: "Hockey",
      email: "kyle@example.com",
      age: 30,
      gender: "Male",
      skillLevel: "Advanced",
    },
    {
      id: "U - 1239",
      username: "Beatrice Henderson",
      avatar:
        "https://images.unsplash.com/photo-1544005313-94ddf0286df2?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      sportsType: "Volleyball",
      email: "beatrice@example.com",
      age: 25,
      gender: "Female",
      skillLevel: "Intermediate",
    },
    {
      id: "U - 1240",
      username: "Danielle Rivera",
      avatar:
        "https://images.unsplash.com/photo-1534528741775-53994a69daeb?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      sportsType: "Cricket",
      email: "danielle@example.com",
      age: 23,
      gender: "Female",
      skillLevel: "Beginner",
    },
    {
      id: "U - 1241",
      username: "Anthony Gordon",
      avatar:
        "https://images.unsplash.com/photo-1531123897727-8f129e1688ce?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      sportsType: "Badminton",
      email: "anthony@example.com",
      age: 27,
      gender: "Male",
      skillLevel: "Advanced",
    },
    {
      id: "U - 1242",
      username: "Emma Vargas",
      avatar:
        "https://images.unsplash.com/photo-1531123897727-8f129e1688ce?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      sportsType: "Football",
      email: "emma@example.com",
      age: 24,
      gender: "Female",
      skillLevel: "Intermediate",
    },
    {
      id: "U - 1243",
      username: "Bianca Gray",
      avatar:
        "https://images.unsplash.com/photo-1580489944761-15a19d654956?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
      sportsType: "Basketball",
      email: "bianca@example.com",
      age: 29,
      gender: "Female",
      skillLevel: "Advanced",
    },
  ];

  const filteredUsers = users.filter(
    (user) =>
      user.username.toLowerCase().includes(searchQuery.toLowerCase()) ||
      user.sportsType.toLowerCase().includes(searchQuery.toLowerCase())
  );

  const handleAddUser = () => {
    setShowAddUserForm(true);
  };

  const handleUserAction = (userId: string, action: string) => {
    console.log(`${action} user:`, userId);
  };

  const handleUserClick = (user: User) => {
    setSelectedUser(user);
  };

  const handleAddUserSubmit = (userData: any) => {
    console.log("Add user:", userData);
    setShowAddUserForm(false);
  };

  return (
    <div className="min-h-screen bg-playli-primary-dark pb-16 md:pb-0">
      <Header
        onMobileMenuToggle={() => setIsMobileSidebarOpen(!isMobileSidebarOpen)}
        onFriendsToggle={() => setIsFriendsSidebarOpen(!isFriendsSidebarOpen)}
        showFriendsToggle={true}
      />

      {/* Mobile Friends Sidebar */}
      <FriendsSidebar
        isOpen={isFriendsSidebarOpen}
        onClose={() => setIsFriendsSidebarOpen(false)}
        isMobile={true}
      />

      <div className="flex flex-col lg:flex-row bg-playli-primary">
        {/* Desktop Friends Sidebar */}
        <div className="hidden lg:block">
          <FriendsSidebar />
        </div>

        {/* Main Content */}
        <main className="flex-1 overflow-auto">
          <div
            className="relative h-48 bg-cover bg-center mb-6 m-3 rounded-lg"
            style={{ backgroundImage: `url(${heroData.backgroundImage})` }}
          >
            <div className="absolute inset-0 bg-gradient-to-r from-black/60 to-black/30 rounded-lg" />
            <div className="relative z-10 p-6 flex flex-col justify-center h-full">
              <div>
                {/* <div className="bg-white/20 backdrop-blur-sm rounded-lg px-3 py-1 text-sm font-medium mb-3 inline-block text-white font-poppins">
                  {heroData.date}
                </div> */}

                <h1 className="text-2xl font-bold text-white font-poppins mb-1">
                  {heroData.title}
                </h1>
                <p className="text-lg text-white/90 font-poppins">
                  {heroData.subtitle}
                </p>
              </div>
            </div>
          </div>

          <div className="p-3">
            {showAddUserForm ? (
              <div className="card bg-playli-primary-dark p-3 rounded-lg ">
                <div className="flex items-center mb-6">
                  <Button
                    variant="ghost"
                    onClick={() => setShowAddUserForm(false)}
                    className="text-white hover:bg-playli-primary-dark mr-4 p-2"
                  >
                    <ArrowLeft className="h-5 w-5" />
                  </Button>
                  <h2 className="text-xl font-semibold text-white font-poppins">
                    Add User
                  </h2>
                </div>

                <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                  <div>
                    <label className="block text-sm text-playli-secondary font-poppins mb-2">
                      Username
                    </label>
                    <Input
                      type="text"
                      placeholder="Enter"
                      className="bg-playli-primary-dark border border-gray-600 text-white placeholder:text-playli-secondary"
                    />
                  </div>
                  <div>
                    <label className="block text-sm text-playli-secondary font-poppins mb-2">
                      Email
                    </label>
                    <Input
                      type="email"
                      placeholder="Enter"
                      className="bg-playli-primary-dark border border-gray-600 text-white placeholder:text-playli-secondary"
                    />
                  </div>
                  <div>
                    <label className="block text-sm text-playli-secondary font-poppins mb-2">
                      Age
                    </label>
                    <Input
                      type="number"
                      placeholder="Enter"
                      className="bg-playli-primary-dark border border-gray-600 text-white placeholder:text-playli-secondary"
                    />
                  </div>
                  <div>
                    <label className="block text-sm text-playli-secondary font-poppins mb-2">
                      Sports Type
                    </label>
                    <select className="w-full bg-playli-primary-dark border border-gray-600 text-white rounded-lg px-3 py-2 text-sm">
                      <option value="">Select</option>
                      <option value="football">Football</option>
                      <option value="basketball">Basketball</option>
                      <option value="tennis">Tennis</option>
                      <option value="cricket">Cricket</option>
                      <option value="hockey">Hockey</option>
                      <option value="volleyball">Volleyball</option>
                      <option value="badminton">Badminton</option>
                    </select>
                  </div>
                  <div>
                    <label className="block text-sm text-playli-secondary font-poppins mb-2">
                      Gender
                    </label>
                    <select className="w-full bg-playli-primary-dark border border-gray-600 text-white rounded-lg px-3 py-2 text-sm">
                      <option value="">Select</option>
                      <option value="male">Male</option>
                      <option value="female">Female</option>
                      <option value="other">Other</option>
                    </select>
                  </div>
                  <div>
                    <label className="block text-sm text-playli-secondary font-poppins mb-2">
                      Skills Level
                    </label>
                    <select className="w-full bg-playli-primary-dark border border-gray-600 text-white rounded-lg px-3 py-2 text-sm">
                      <option value="">Select</option>
                      <option value="beginner">Beginner</option>
                      <option value="intermediate">Intermediate</option>
                      <option value="advanced">Advanced</option>
                    </select>
                  </div>
                </div>

                <div className="flex justify-end mt-20">
                  <Button
                    className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary font-medium px-10 py-2 rounded-lg transition-colors font-poppins"
                    onClick={() => handleAddUserSubmit({})}
                  >
                    Add
                  </Button>
                </div>
              </div>
            ) : selectedUser ? (
              <div className="card bg-playli-primary-dark p-3 rounded-lg ">
                <div className="flex items-center mb-6">
                  <Button
                    variant="ghost"
                    onClick={() => setSelectedUser(null)}
                    className="text-white hover:bg-playli-primary-dark mr-4 p-2"
                  >
                    <ArrowLeft className="h-5 w-5" />
                  </Button>
                  <h2 className="text-xl font-semibold text-white font-poppins">
                    User Details
                  </h2>
                </div>

                <div className="flex items-center space-x-6 mb-8">
                  <img
                    src={selectedUser.avatar}
                    alt={selectedUser.username}
                    className="w-24 h-24 rounded-full"
                  />
                  <div>
                    <h3 className="text-2xl font-bold text-white font-poppins mb-2">
                      {selectedUser.username}
                    </h3>
                    <p className="text-playli-secondary font-poppins mb-1">
                      {selectedUser.email}
                    </p>
                    <Badge className="bg-playli-accent text-playli-primary border-none">
                      {selectedUser.skillLevel}
                    </Badge>
                  </div>
                </div>

                <div className="grid grid-cols-2 md:grid-cols-4 gap-6">
                  <div>
                    <p className="text-sm text-playli-secondary font-poppins mb-1">
                      User ID:
                    </p>
                    <p className="text-white font-poppins">{selectedUser.id}</p>
                  </div>
                  <div>
                    <p className="text-sm text-playli-secondary font-poppins mb-1">
                      Sports Type:
                    </p>
                    <p className="text-white font-poppins">
                      {selectedUser.sportsType}
                    </p>
                  </div>
                  <div>
                    <p className="text-sm text-playli-secondary font-poppins mb-1">
                      Age:
                    </p>
                    <p className="text-white font-poppins">
                      {selectedUser.age}
                    </p>
                  </div>
                  <div>
                    <p className="text-sm text-playli-secondary font-poppins mb-1">
                      Gender:
                    </p>
                    <p className="text-white font-poppins">
                      {selectedUser.gender}
                    </p>
                  </div>
                </div>
              </div>
            ) : (
              <>
                <div className="card bg-playli-primary-dark p-3 rounded-lg ">
                  <div className="mb-6 flex justify-between flex-wrap items-center">
                    <h2 className="text-xl font-semibold text-white font-poppins">
                      Users
                    </h2>
                    <div className="flex items-center flex-wrap space-x-4  gap-2">
                      <div className="relative">
                        <Input
                          type="text"
                          placeholder="Search Here..."
                          value={searchQuery}
                          onChange={(e) => setSearchQuery(e.target.value)}
                          className="bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-2 pl-10 text-sm focus:border-playli-accent focus:outline-none w-64 text-white placeholder:text-playli-secondary"
                        />
                        <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-playli-secondary h-4 w-4" />
                      </div>
                      <Button
                        onClick={handleAddUser}
                        className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary font-medium px-6 py-2 rounded-lg transition-colors font-poppins"
                      >
                        Add User
                      </Button>
                    </div>
                  </div>

                  {/* Users Table */}
                  {/* <div className="bg-playli-primary-dark  rounded-lg  overflow-hidden">
                    <div className="overflow-x-auto">
                      <table className="w-full">
                        <thead className="bg-green-500/20">
                          <tr>
                            <th className="text-left p-3 text-sm font-medium text-playli-secondary font-poppins">
                              User ID
                            </th>
                            <th className="text-left p-3 text-sm font-medium text-playli-secondary font-poppins">
                              Username
                            </th>
                            <th className="text-left p-3 text-sm font-medium text-playli-secondary font-poppins">
                              Sports Type
                            </th>
                            <th className="text-left p-3 text-sm font-medium text-playli-secondary font-poppins">
                              Action
                            </th>
                          </tr>
                        </thead>
                        <tbody className="divide-y divide-gray-700">
                          {filteredUsers.map((user) => (
                            <tr
                              key={user.id}
                              className="hover:bg-playli-primary-dark/50 transition-colors"
                            >
                              <td className="p-3 text-sm text-white font-poppins">
                                {user.id}
                              </td>
                              <td className="p-3">
                                <div
                                  className="flex items-center space-x-3 cursor-pointer hover:text-playli-accent transition-colors"
                                  onClick={() => handleUserClick(user)}
                                >
                                  <img
                                    src={user.avatar}
                                    alt={user.username}
                                    className="w-8 h-8 rounded-lg"
                                  />
                                  <span className="text-sm text-white font-poppins">
                                    {user.username}
                                  </span>
                                </div>
                              </td>
                              <td className="p-3 text-sm text-white font-poppins">
                                {user.sportsType}
                              </td>
                              <td className="p-3">
                                <div className="flex space-x-0">
                                  <button
                                    className="p-1 text-blue-400 text-blue-500"
                                    onClick={() =>
                                      handleUserAction(user.id, "view")
                                    }
                                  >
                                    <Eye className="h-4 w-4 text-blue-500" />
                                  </button>
                                  <button
                                    className="p-1 rounded-lg text-green-500 transition-colors"
                                    onClick={() =>
                                      handleUserAction(user.id, "message")
                                    }
                                  >
                                    <EditIcon className="h-4 w-4 text-green-500 "/>
                                
                                  </button>
                                    <button
                                      className="p-1 rounded-lg text-red-500 transition-colors"
                                      onClick={() => handleUserAction(user.id, "delete")}
                                      title="Delete"
                                    >
                                      <svg
                                        xmlns="http://www.w3.org/2000/svg"
                                        className="h-4 w-4"
                                        fill="none"
                                        viewBox="0 0 24 24"
                                        stroke="currentColor"
                                        strokeWidth={2}
                                      >
                                        <path
                                          strokeLinecap="round"
                                          strokeLinejoin="round"
                                          d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m2 0v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6m5 6v6m4-6v6"
                                        />
                                      </svg>
                                  </button>
                                </div>  
                              </td>
                            </tr>
                          ))}
                        </tbody>
                      </table>
                    </div>
                  </div> */}
                  {/* ✅ Desktop Table View */}
                  <div className="bg-playli-primary-dark rounded-lg overflow-hidden hidden md:block">
                    <div className="overflow-x-auto">
                      <table className="w-full">
                        <thead className="bg-green-500/20">
                          <tr>
                            <th className="text-left p-3 text-sm font-medium text-playli-secondary font-poppins">
                              User ID
                            </th>
                            <th className="text-left p-3 text-sm font-medium text-playli-secondary font-poppins">
                              Username
                            </th>
                            <th className="text-left p-3 text-sm font-medium text-playli-secondary font-poppins">
                              Sports Type
                            </th>
                            <th className="text-left p-3 text-sm font-medium text-playli-secondary font-poppins">
                              Action
                            </th>
                          </tr>
                        </thead>
                        <tbody className="divide-y divide-gray-700">
                          {filteredUsers.map((user) => (
                            <tr
                              key={user.id}
                              className="hover:bg-playli-primary-dark/50 transition-colors"
                            >
                              <td className="p-3 text-sm text-white font-poppins">
                                {user.id}
                              </td>
                              <td className="p-3">
                                <div
                                  className="flex items-center space-x-3 cursor-pointer hover:text-playli-accent"
                                  onClick={() => handleUserClick(user)}
                                >
                                  <img
                                    src={user.avatar}
                                    alt={user.username}
                                    className="w-8 h-8 rounded-lg"
                                  />
                                  <span className="text-sm text-white font-poppins">
                                    {user.username}
                                  </span>
                                </div>
                              </td>
                              <td className="p-3 text-sm text-white font-poppins">
                                {user.sportsType}
                              </td>
                              <td className="p-3">
                                <div className="flex space-x-2">
                                  <button
                                    className="p-1"
                                    onClick={() =>
                                      handleUserAction(user.id, "view")
                                    }
                                  >
                                    <Eye className="h-4 w-4 text-blue-500" />
                                  </button>
                                  <button
                                    className="p-1"
                                    onClick={() =>
                                      handleUserAction(user.id, "message")
                                    }
                                  >
                                    <EditIcon className="h-4 w-4 text-green-500" />
                                  </button>
                                  <button
                                    className="p-1"
                                    onClick={() =>
                                      handleUserAction(user.id, "delete")
                                    }
                                    title="Delete"
                                  >
                                    <svg
                                      className="h-4 w-4 text-red-500"
                                      fill="none"
                                      viewBox="0 0 24 24"
                                      stroke="currentColor"
                                    >
                                      <path
                                        strokeLinecap="round"
                                        strokeLinejoin="round"
                                        strokeWidth={2}
                                        d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m2 0v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6m5 6v6m4-6v6"
                                      />
                                    </svg>
                                  </button>
                                </div>
                              </td>
                            </tr>
                          ))}
                        </tbody>
                      </table>
                    </div>
                  </div>

                  {/* ✅ Mobile Card View */}
                  <div className="md:hidden space-y-4">
                    {filteredUsers.map((user) => (
                      // <div key={user.id} className="bg-playli-primary-dark border border-gray-700 p-4 rounded-lg shadow space-y-3">
                      //   <div>
                      //     <p className="text-xs text-playli-secondary">User ID</p>
                      //     <p className="text-white font-semibold">{user.id}</p>
                      //   </div>
                      //   <div className="flex items-center space-x-3">
                      //     <img src={user.avatar} alt={user.username} className="w-10 h-10 rounded-lg" />
                      //     <div>
                      //       <p className="text-xs text-playli-secondary">Username</p>
                      //       <p className="text-white font-poppins"  onClick={() => handleUserClick(user)}>{user.username}</p>
                      //     </div>
                      //   </div>
                      //   <div>
                      //     <p className="text-xs text-playli-secondary">Sports Type</p>
                      //     <p className="text-white">{user.sportsType}</p>
                      //   </div>
                      //   <div>
                      //     <p className="text-xs text-playli-secondary">Actions</p>
                      //     <div className="flex space-x-4 mt-1">
                      //       <button onClick={() => handleUserAction(user.id, "view")}>
                      //         <Eye className="h-5 w-5 text-blue-400" />
                      //       </button>
                      //       <button onClick={() => handleUserAction(user.id, "message")}>
                      //         <EditIcon className="h-5 w-5 text-green-500" />
                      //       </button>
                      //       <button onClick={() => handleUserAction(user.id, "delete")}>
                      //         <svg className="h-5 w-5 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      //           <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2}
                      //             d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m2 0v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6m5 6v6m4-6v6" />
                      //         </svg>
                      //       </button>
                      //     </div>
                      //   </div>
                      // </div>
                      <div className="bg-[#0C1C2E] rounded-2xl p-4 border border-gray-600 shadow-md flex justify-between items-start max-w-md mx-auto">
                        {/* Left Section */}
                        <div className="flex space-x-3">
                          <img
                            src={user.avatar}
                            alt={user.username}
                            className="w-12 h-12 rounded-xl object-cover"
                            onClick={() => handleUserClick(user)}
                          />
                          <div>
                            <p className="text-sm text-white font-semibold">
                            {user.id}
                            </p>
                            <p className="text-white text-base font-bold">
                              {user.username}
                            </p>
                            <p className="text-gray-400 text-sm mt-1">
                              Sports Type: {user.sportsType}
                            </p>
                            {/* <p className="text-gray-400 text-sm">{user.date}</p> */}
                          </div>
                        </div>

                        {/* Right Actions */}
                        <div className="flex gap-3">
                          {/* <button onClick={() => handleUserAction(user.id, "view")}>
             <Eye className="h-5 w-5 text-blue-400" />
           </button> */}
                          <button
                            onClick={() => handleUserAction(user.id, "message")}
                          >
                            <EditIcon className="h-5 w-5 text-green-500" />
                          </button>
                          <button
                            onClick={() => handleUserAction(user.id, "delete")}
                          >
                            <svg
                              className="h-5 w-5 text-red-500"
                              fill="none"
                              viewBox="0 0 24 24"
                              stroke="currentColor"
                            >
                              <path
                                strokeLinecap="round"
                                strokeLinejoin="round"
                                strokeWidth={2}
                                d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m2 0v14a2 2 0 01-2 2H6a2 2 0 01-2-2V6m5 6v6m4-6v6"
                              />
                            </svg>
                          </button>
                        </div>
                      </div>
                    ))}
                  </div>
                </div>
              </>
            )}
          </div>
        </main>
      </div>
    </div>
  );
}
