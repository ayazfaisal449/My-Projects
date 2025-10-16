interface NotificationsProps {
  onNotificationToggle?: () => void;
}
export default function Notifications({ onNotificationToggle }: NotificationsProps) {
  return (
    <div className="min-h-screen w-full flex items-center justify-center bg-playli-primary-dark pb-16 md:pb-0">
      <div className="text-center">
        <h1 className="text-4xl font-bold text-white mb-4 font-poppins">Notifications</h1>
        <p className="text-playli-secondary font-poppins">Notifications panel will be implemented here</p>
      </div>
    </div>
  );
}
