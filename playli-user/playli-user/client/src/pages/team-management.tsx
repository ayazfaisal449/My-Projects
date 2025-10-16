import { useState } from "react";
import { Header } from "@/components/header";
import { FriendsSidebar } from "@/components/friends-sidebar";
import { CreateTeamForm } from "@/components/create-team-form";
import { TeamDetailView } from "@/components/team-detail-view";
import { TeamTabs, TeamTab } from "@/components/team-tabs";
import { InviteDetailModal } from "@/components/invite-detail-modal";
import { MatchResultForm } from "@/components/match-result-form";
import { HeroSection } from "@/components/hero-section";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Badge } from "@/components/ui/badge";
import { FaEye, FaEdit, FaTrash, FaCommentDots } from "react-icons/fa";
import {
  Search,
  Eye,
  MessageCircle,
  Settings,
  Users,
  Check,
  X,
  TrendingUp,
  Pencil,
  Trash2,
  EditIcon,
} from "lucide-react";
import { Link } from "wouter";

interface TeamManagementProps {
  onNotificationToggle?: () => void;
}

export default function TeamManagement({
  onNotificationToggle,
}: TeamManagementProps) {
  const [activeTab, setActiveTab] = useState<TeamTab>("my-teams");
  const [searchQuery, setSearchQuery] = useState("");
  const [isFriendsSidebarOpen, setIsFriendsSidebarOpen] = useState(false);
  const [showCreateForm, setShowCreateForm] = useState(false);
  const [selectedTeam, setSelectedTeam] = useState<any>(null);
  const [showTeamDetail, setShowTeamDetail] = useState(false);
  const [showInviteDetail, setShowInviteDetail] = useState(false);
  const [selectedInvite, setSelectedInvite] = useState<any>(null);
  const [showMatchForm, setShowMatchForm] = useState(false);
  const [isMobileSidebarOpen, setIsMobileSidebarOpen] = useState(false);

  const getTabTitle = () => {
    switch (activeTab) {
      case "my-teams":
        return "My Teams";
      case "invited-players":
        return "Invited Players";
      case "match-results":
        return "Match Results";
      case "received-invitations":
        return "Received Invitations";
      default:
        return "My Teams";
    }
  };

  const teams = [
    {
      id: 1,
      name: "Thunder Strikers",
      sport: "Football Team",
      membersRequired: 12,
      status: "Complete",
      image:
        "https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250",
      icons: ["💬", "👥", "⚙️"],
    },
    {
      id: 2,
      name: "Alex's Hoopers",
      sport: "Basketball Team",
      membersRequired: 10,
      status: "Incomplete",
      image:
        "https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250",
      icons: ["💬", "👥", "⚙️"],
    },
    {
      id: 3,
      name: "Downtown Dunkers",
      sport: "Hockey Team",
      membersRequired: 14,
      status: "Complete",
      image:
        "https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250",
      icons: ["💬", "👥", "⚙️"],
    },
    {
      id: 4,
      name: "All Stars",
      sport: "Volleyball Team",
      membersRequired: 12,
      status: "Incomplete",
      image:
        "https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250",
      icons: ["💬", "👥", "⚙️"],
    },
    {
      id: 5,
      name: "Downtown Dunkers",
      sport: "Hockey Team",
      membersRequired: 14,
      status: "Complete",
      image:
        "https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250",
      icons: ["💬", "👥", "⚙️"],
    },
    {
      id: 6,
      name: "All Stars",
      sport: "Volleyball Team",
      membersRequired: 12,
      status: "Incomplete",
      image:
        "https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250",
      icons: ["💬", "👥", "⚙️"],
    },
  ];
  const heroData = {
    date: "",
    title: "",
    subtitle: "Team Management",
    backgroundImage:
      "https://images.unsplash.com/photo-1431324155629-1a6deb1dec8d?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&h=400",
  };
  const getStatusColor = (status: string) => {
    switch (status) {
      case "Complete":
        return "bg-[#15413b] rounded-lg text-playli-primary";
      case "Incomplete":
        return "bg-yellow-500/20  rounded-lg text-yellow-400";
      default:
        return "bg-gray-600 text-gray-200";
    }
  };
  const getEventStatusColor = (status: string) => {
    switch (status) {
      case "Accepted":
        return "bg-green-600/20 text-white";
      case "Rejected":
        return "bg-red-600/30 text-white";
      case "Pending":
        return "bg-yellow-600/30 text-white";
      default:
        return "bg-gray-600 text-white";
    }
  };

  const invitedPlayersStats = [
    { title: "Total Invited Member", count: 40, color: "bg-blue-500" },
    {
      title: "Total Confirmed Invitations",
      count: 40,
      color: "bg-playli-accent",
    },
    { title: "Total Declined Invitations", count: 40, color: "bg-red-500" },
  ];

  const invitedPlayersData = [
    {
      id: "P - 1234",
      name: "Sandra Cooper",
      status: "Accepted",
      avatar:
        "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
    {
      id: "P - 1234",
      name: "Maria Hayes",
      status: "Pending",
      avatar:
        "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
    {
      id: "P - 1234",
      name: "Alex Henderson",
      status: "Rejected",
      avatar:
        "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
    {
      id: "P - 1234",
      name: "Kyle Sanders",
      status: "Pending",
      avatar:
        "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },

    {
      id: "P - 1234",
      name: "Danielle Rivera",
      status: "Accepted",
      avatar:
        "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
    {
      id: "P - 1234",
      name: "Anthony Gordon",
      status: "Pending",
      avatar:
        "https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },

    {
      id: "P - 1234",
      name: "Bianca Gray",
      status: "Accepted",
      avatar:
        "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=40&h=40",
    },
  ];

  const matchResults = [
    {
      id: 1,
      name: "Thunder Strikers",
      sport: "Football Team",
      members: 12,
      status: "Win",
      image:
        "https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250",
    },
    {
      id: 2,
      name: "Alex's Hoopers",
      sport: "Basketball Team",
      members: 10,
      status: "Loss",
      image:
        "https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250",
    },
    {
      id: 3,
      name: "Downtown Dunkers",
      sport: "Hockey Team",
      members: 14,
      status: "",
      image:
        "https://images.unsplash.com/photo-1578662996442-48f60103fc96?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250",
    },
    {
      id: 4,
      name: "All Stars",
      sport: "Volleyball Team",
      members: 12,
      status: "Loss",
      image:
        "https://images.unsplash.com/photo-1612872087720-bb876e2e67d1?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250",
    },
  ];

  const receivedInvitations = [
    {
      id: 1,
      name: "Thunder Strikers",
      organizer: "Patrick Wagner",
      assignedRole: "Team Lead",
      sportsType: "Football",
      location: "123 Main Street",
      image:
        "https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250",
    },
    {
      id: 2,
      name: "Alex's Hoopers",
      organizer: "Patrick Wagner",
      assignedRole: "Team Lead",
      sportsType: "Basketball",
      location: "123 Main Street",
      image:
        "https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250",
    },
  ];

  const handleCreateTeam = () => {
    setShowCreateForm(true);
  };

  const handleTeamClick = (team: any) => {
    setSelectedTeam(team);
    setShowTeamDetail(true);
  };

  const handleInviteClick = (invite: any) => {
    setSelectedInvite(invite);
    setShowInviteDetail(true);
  };

  const handleMatchResultClick = (team: any) => {
    setSelectedTeam(team);
    setShowMatchForm(true);
  };

  const handleCreateTeamSubmit = (teamData: any) => {
    console.log("Creating team:", teamData);
    setShowCreateForm(false);
  };

  const handleMatchResultSave = (matchData: any) => {
    console.log("Saving match result:", matchData);
    setShowMatchForm(false);
  };

  const filteredTeams = teams.filter(
    (team) =>
      team.name.toLowerCase().includes(searchQuery.toLowerCase()) ||
      team.sport.toLowerCase().includes(searchQuery.toLowerCase())
  );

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
        <main className="flex-1 overflow-auto bg-playli-primary">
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
          <TeamTabs activeTab={activeTab} onTabChange={setActiveTab} />

          <div className=" p-3 m-3 rounded-lg">
            <div className="card bg-playli-primary-dark p-3 rounded-lg ">
              {showCreateForm ? (
                <CreateTeamForm
                  onBack={() => setShowCreateForm(false)}
                  onCreateTeam={handleCreateTeamSubmit}
                />
              ) : showTeamDetail ? (
                <TeamDetailView
                  team={selectedTeam}
                  onBack={() => setShowTeamDetail(false)}
                  onInviteClick={handleInviteClick}
                />
              ) : showMatchForm ? (
                <MatchResultForm
                  onBack={() => setShowMatchForm(false)}
                  team={selectedTeam}
                  onSave={handleMatchResultSave}
                />
              ) : (
                <>
                  <div className="mb-6 flex justify-between flex-wrap gap-2 items-center">
                    <h2 className="text-xl font-semibold text-white font-poppins">
                      {getTabTitle()}
                    </h2>
                    <div className="flex items-center flex-wrap gap-3 space-x-4">
                      <div className="relative">
                        <Input
                          type="text"
                          placeholder="Search here..."
                          value={searchQuery}
                          onChange={(e) => setSearchQuery(e.target.value)}
                          className="bg-playli-primary-dark border border-gray-600 rounded-lg px-4 py-2 pl-10 text-sm focus:border-playli-accent focus:outline-none w-64 text-white placeholder:text-playli-secondary"
                        />
                        <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-playli-secondary h-4 w-4" />
                      </div>
                      {activeTab === "my-teams" && (
                        <Button
                          onClick={handleCreateTeam}
                          className="bg-playli-accent hover:bg-playli-accent/90 text-playli-primary font-medium px-6 py-2 rounded-lg transition-colors font-poppins"
                        >
                          Create Team
                        </Button>
                      )}
                    </div>
                  </div>

                  {/* My Teams Tab */}
                  {activeTab === "my-teams" && (
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3  xl:grid-cols-4 gap-6">
                      {filteredTeams.map((team) => (
                        <div
                          key={team.id}
                          className="bg-playli-primary-dark rounded-lg overflow-hidden border p-2 shadow-xl border-gray-800 cursor-pointer transition-colors"
                        >
                          <img
                            src={team.image}
                            alt={team.name}
                            className="w-full rounded-lg h-32 object-cover"
                            onClick={() => handleTeamClick(team)}
                          />
                          <div className="p-4">
                            <div className="flex items-center justify-between space-x-2 mb-2">
                              {/* Team name opens invited players tab */}
                              <Link href="#">
                                <h3
                                  className="text-lg font-semibold text-success font-poppins underline cursor-pointer"
                                  onClick={(e) => {
                                    e.stopPropagation();
                                    setActiveTab("invited-players");
                                  }}
                                  style={{ color: "#16DB65" }}
                                >
                                  {team.name}
                                </h3>
                              </Link>
                              <div
                                style={{
                                  display: "flex",
                                  justifyContent: "flex-end",
                                  marginTop: "10px",
                                  gap: "10px",
                                }}
                              >
                                {team.status ? (
                                  <>
                                    {team.status === "Complete" && (
                                      <>
                                        <Link href="/chat">
                                          <FaCommentDots
                                            style={{
                                              cursor: "pointer",
                                              color: "#40C4FF",
                                            }}
                                            title="Chat"
                                          />
                                        </Link>
                                        <FaEdit
                                          style={{
                                            cursor: "pointer",
                                            color: "#2ecc71",
                                          }}
                                          title="Edit"
                                          onClick={(e) => {
                                            e.stopPropagation();
                                            setShowCreateForm(true);
                                            setSelectedTeam({
                                              ...team,
                                              showUpcomingEvents: true,
                                            });
                                          }}
                                        />
                                        <FaTrash
                                          style={{
                                            cursor: "pointer",
                                            color: "#e74c3c",
                                          }}
                                          title="Delete"
                                        />
                                      </>
                                    )}
                                    {team.status === "Incomplete" && (
                                      <>
                                        <FaEdit
                                          style={{
                                            cursor: "pointer",
                                            color: "#2ecc71",
                                          }}
                                          title="Edit"
                                          onClick={(e) => {
                                            e.stopPropagation();
                                            setShowCreateForm(true);
                                            setSelectedTeam({
                                              ...team,
                                              showUpcomingEvents: true,
                                            });
                                          }}
                                        />
                                        <FaTrash
                                          style={{
                                            cursor: "pointer",
                                            color: "#e74c3c",
                                          }}
                                          title="Delete"
                                        />
                                      </>
                                    )}
                                  </>
                                ) : (
                                  <FaEye
                                    style={{
                                      cursor: "pointer",
                                      color: "#40C4FF",
                                    }}
                                    title="View"
                                  />
                                )}
                              </div>
                            </div>
                            <p className="text-sm text-playli-secondary font-poppins mb-2">
                              {team.sport}
                            </p>
                            <p className="text-sm text-playli-secondary font-poppins mb-3">
                              {team.membersRequired} Members Required
                            </p>
                            {team.status ? (
                              <Badge
                                className={`text-xs px-3 py-1 ${getStatusColor(
                                  team.status
                                )} border-none`}
                              >
                                {team.status}
                              </Badge>
                            ) : (
                              <span className="text-xs text-playli-secondary">
                                No status
                              </span>
                            )}
                          </div>
                        </div>
                      ))}

                      {/* Card without icon and status */}
                      <div
                        className="bg-playli-primary-dark rounded-lg overflow-hidden border p-2 shadow-xl border-gray-800 cursor-pointer"
                        // Clicking this card opens team detail
                        onClick={() =>
                          handleTeamClick({
                            id: "no-icon",
                            name: "No Icon Team",
                            sport: "Unknown Sport",
                            membersRequired: 0,
                            status: "",
                            image:
                              "https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250",
                          })
                        }
                      >
                        <img
                          src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&h=250"
                          alt="No Icon Team"
                          className="w-full rounded-lg h-32 object-cover"
                        />
                        <div className="p-4">
                          <div className="flex items-center justify-between space-x-2 mb-2">
                            <h3 className="text-lg font-semibold text-success font-poppins">
                              No Icon Team
                            </h3>
                            {/* No icon here */}
                          </div>
                          <p className="text-sm text-playli-secondary font-poppins mb-2">
                            Unknown Sport
                          </p>
                          <p className="text-sm text-playli-secondary font-poppins mb-3">
                            0 Members Required
                          </p>
                          {/* No status here */}
                        </div>
                      </div>
                    </div>
                  )}

                  {activeTab === "invited-players" && (
                    <div className="space-y-6">
                      <div className="grid grid-cols-1 md:grid-cols-3 gap-4">
                        {invitedPlayersStats.map((stat, index) => (
                          <div
                            key={index}
                            className="bg-playli-primary-dark rounded-lg p-6 border border-gray-700"
                          >
                            <div className="flex items-center justify-between">
                              <div>
                                <p className="text-sm text-playli-secondary font-poppins mb-2">
                                  {stat.title}
                                </p>
                                <p className="text-3xl font-bold text-white font-poppins">
                                  {stat.count}
                                </p>
                              </div>
                              <div
                                className={`w-12 h-12 ${stat.color} rounded-lg flex items-center justify-center`}
                              >
                                <Users className="h-6 w-6 text-white" />
                              </div>
                            </div>
                          </div>
                        ))}
                      </div>

                      {/* Players Table */}

                      <div className="hidden md:block">
                        <div className="bg-playli-primary-dark rounded-lg border border-gray-700">
                          <div className="p-4 border-b border-gray-700">
                            <h3 className="text-lg font-semibold text-white font-poppins">
                              <b className="text-playli-accent">
                                Thunder Strikers -
                              </b>{" "}
                              Invited Players
                            </h3>
                          </div>
                          <div className="overflow-x-auto">
                            <table className="w-full">
                              <thead className="bg-green-500/20">
                                <tr>
                                  <th className="text-left p-4 text-sm font-medium text-playli-secondary font-poppins">
                                    Player ID
                                  </th>
                                  <th className="text-left p-4 text-sm font-medium text-playli-secondary font-poppins">
                                    Player Name
                                  </th>
                                  <th className="text-left p-4 text-sm font-medium text-playli-secondary font-poppins">
                                    Event Status
                                  </th>
                                  <th className="text-left p-4 text-sm font-medium text-playli-secondary font-poppins">
                                    Action
                                  </th>
                                </tr>
                              </thead>
                              <tbody className="divide-y divide-gray-700">
                                {invitedPlayersData.map((player, index) => (
                                  <tr
                                    key={index}
                                    className="hover:bg-playli-primary-dark/50 transition-colors"
                                  >
                                    <td className="p-4 text-sm text-white font-poppins">
                                      {player.id}
                                    </td>
                                    <td className="p-4">
                                      <div className="flex items-center space-x-3">
                                        <img
                                          src={player.avatar}
                                          alt={player.name}
                                          className="w-10 h-10 rounded-lg"
                                        />
                                        <span className="text-sm text-white font-poppins">
                                          {player.name}
                                        </span>
                                      </div>
                                    </td>
                                    <td className="p-4">
                                      <Badge
                                        className={`text-xs px-3 py-1 rounded-lg ${getEventStatusColor(
                                          player.status
                                        )} border-none`}
                                      >
                                        {player.status}
                                      </Badge>
                                    </td>
                                    <td className="p-4">
                                      {player.status === "Accepted" && (
                                        <Button
                                          variant="ghost"
                                          size="sm"
                                          className="text-playli-secondary hover:text-white hover:bg-gray-700"
                                        >
                                          <Link href="/chat">
                                            <MessageCircle className="h-8 w-8 text-playli-accent" />
                                          </Link>
                                        </Button>
                                      )}
                                    </td>
                                  </tr>
                                ))}
                              </tbody>
                            </table>
                          </div>
                        </div>{" "}
                      </div>
                      {/* CARD VIEW - Mobile only */}
                      <div className="block md:hidden space-y-4">
                        <h3 className="text-lg font-semibold text-white font-poppins px-2">
                          <b className="text-playli-accent">
                            Thunder Strikers -
                          </b>{" "}
                          Invited Players
                        </h3>

                        {invitedPlayersData.map((player, index) => (
                          <div
                            key={index}
                            className="bg-[#0C1C2E] rounded-2xl p-4 borde border border-gray-700"
                          >
                            {/* Basic Info */}
                            <div className="flex items-center gap-3 mb-2">
                              <img
                                src={player.avatar}
                                alt={player.name}
                                className="w-12 h-12 rounded-lg"
                              />
                              <div>
                                <p className="text-white text-sm font-semibold font-poppins">
                                  Player ID: {player.id}
                                </p>
                                <p className="text-white text-sm font-poppins">
                                  Name: {player.name}
                                </p>
                              </div>
                            </div>

                            {/* Status */}
                            <div className="mb-2">
                              <Badge
                                className={`text-xs px-3 py-1 rounded-lg ${getEventStatusColor(
                                  player.status
                                )} border-none`}
                              >
                                {player.status}
                              </Badge>
                            </div>

                            {/* Action */}
                            {player.status === "Accepted" && (
                              <div>
                                <Link href="/chat">
                                  <MessageCircle className="h-6 w-6 text-playli-accent" />
                                </Link>
                              </div>
                            )}
                          </div>
                        ))}
                      </div>
                    </div>
                  )}

                  {/* Match Results Tab */}
                  {activeTab === "match-results" && (
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                      {matchResults.map((team) => (
                        <div
                          key={team.id}
                          className="bg-playli-primary-dark rounded-lg overflow-hidden border shadow-xl p-2 border-gray-800 cursor-pointer hover:border-gray-800 transition-colors"
                          onClick={() => handleMatchResultClick(team)}
                        >
                          <img
                            src={team.image}
                            alt={team.name}
                            className="w-full h-50 object-cover rounded-lg"
                          />
                          <div className="p-4">
                            <div className="flex items-center justify-between  space-x-2 mb-2">
                              <h3 className="text-lg font-semibold text-white font-poppins">
                                {team.name}
                              </h3>
                              {team.status === "Win" ||
                              team.status === "Loss" ? (
                                <Badge
                                  className={`text-xs px-3 py-1 rounded-lg ${
                                    team.status === "Win"
                                      ? "bg-playli-accent text-playli-primary"
                                      : "bg-red-500/20 text-red-400"
                                  } border-none`}
                                >
                                  {team.status}
                                </Badge>
                              ) : (
                                <div className="flex items-center gap-2">
                                  <button className="hover:text-red-400">
                                    <Trash2 className="w-4 h-4 text-red-500" />
                                  </button>
                                  <button className="hover:text-yellow-400">
                                    <EditIcon className="h-4 w-4 text-green-500 " />
                                  </button>
                                </div>
                              )}
                            </div>
                            <p className="text-sm text-playli-secondary font-poppins mb-2">
                              {team.sport}
                            </p>
                            <p className="text-sm text-playli-secondary font-poppins mb-3">
                              {team.members} Members
                            </p>
                          </div>
                        </div>
                      ))}
                    </div>
                  )}

                  {/* Received Invitations Tab */}
                  {activeTab === "received-invitations" && (
                    <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3  xl:grid-cols-4 gap-6">
                      {receivedInvitations.map((invitation) => (
                        <div
                          key={invitation.id}
                          className="bg-playli-primary-dark rounded-lg overflow-hidden p-2 shadow-xl border border-gray-800"
                        >
                          <img
                            src={invitation.image}
                            alt={invitation.name}
                            className="w-full h-50 object-cover rounded-lg"
                          />
                          <div className="p-4">
                            <div className="flex items-center justify-between mb-2">
                              <div className="flex items-center space-x-2">
                                {/* <div className="bg-playli-accent/20 p-1.5 rounded-lg">
                                <Users className="h-4 w-4 text-playli-accent" />
                              </div> */}
                                <h3 className="text-lg font-semibold text-white font-poppins">
                                  {invitation.name}
                                </h3>
                              </div>
                              <div className="flex space-x-2">
                                {/* Green Accept Button */}
                                <button className="w-6 h-6 border border-green-500 rounded-full flex items-center justify-center hover:bg-green-500/10 transition-colors">
                                  <Check className="h-4 w-4 text-green-500" />
                                </button>

                                {/* Red Reject Button */}
                                <button className="w-6 h-6 border border-red-500 rounded-full flex items-center justify-center hover:bg-red-500/10 transition-colors">
                                  <X className="h-4 w-4 text-red-500" />
                                </button>
                              </div>
                            </div>
                            <div className="space-y-1 text-sm">
                              <p className="text-playli-secondary    font-poppins">
                                <span className="font-medium   text-white">
                                  Organizer :
                                </span>{" "}
                                {invitation.organizer}
                              </p>
                              <p className="text-playli-secondary font-poppins">
                                <span className="font-medium text-white">
                                  Assigned Role :
                                </span>{" "}
                                {invitation.assignedRole}
                              </p>
                              <p className="text-playli-secondary font-poppins">
                                <span className="font-medium text-white">
                                  Sports Type :
                                </span>{" "}
                                {invitation.sportsType}
                              </p>
                              <p className="text-playli-secondary font-poppins">
                                <span className="font-medium text-white">
                                  Location :
                                </span>{" "}
                                {invitation.location}
                              </p>
                            </div>
                          </div>
                        </div>
                      ))}
                    </div>
                  )}
                </>
              )}
            </div>
          </div>
        </main>
      </div>

      {/* Modals */}
      <InviteDetailModal
        isOpen={showInviteDetail}
        onClose={() => setShowInviteDetail(false)}
        invite={selectedInvite}
      />
    </div>
  );
}
