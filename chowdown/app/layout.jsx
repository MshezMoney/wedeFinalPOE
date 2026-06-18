import './globals.css';

export const metadata = {
  title: 'CHOW DOWN - Inventory Management',
  description: 'CHOW DOWN staff and inventory management system for stock keeping and operations.',
};

export default function RootLayout({ children }) {
  return (
    <html lang="en">
      <body>{children}</body>
    </html>
  );
}
