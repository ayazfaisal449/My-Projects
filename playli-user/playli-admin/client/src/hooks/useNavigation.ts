import { useState, useEffect } from 'react';
import { useLocation } from 'wouter';

export interface NavigationItem {
  id: string;
  label: string;
  icon: string;
  path: string;
}

export const navigationItems: NavigationItem[] = [
  { id: 'dashboard', label: 'Dashboard', icon: 'grid-3x3', path: '/' },
  { id: 'users', label: 'Users', icon: 'users', path: '/users' },
  { id: 'events', label: 'Events', icon: 'calendar', path: '/events' },
  { id: 'payments', label: 'Payments', icon: 'receipt-text', path: '/payments' },
  { id: 'reports', label: 'Reports', icon: 'file-text', path: '/reports' },
  { id: 'settings', label: 'Settings', icon: 'settings', path: '/settings' },
];

export function useNavigation() {
  const [location] = useLocation();
  const [activeItem, setActiveItem] = useState<string>('dashboard');

  useEffect(() => {
    const currentItem = navigationItems.find(item => item.path === location);
    if (currentItem) {
      setActiveItem(currentItem.id);
    }
  }, [location]);

  return {
    activeItem,
    navigationItems,
  };
}
