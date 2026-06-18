'use client';

import { useEffect, useMemo, useState } from 'react';
import { useRouter } from 'next/navigation';

const defaultInventory = [
  { id: 'CD-0012', name: 'Boerewors Rolls (Bulk)', category: 'PROTEINS', price: 122.5, stock: 46 },
  { id: 'CD-0018', name: 'Pre-Pack Frozen Wingz', category: 'FROZEN', price: 89.0, stock: 22 },
  { id: 'CD-0024', name: 'Rooibos Infusion', category: 'CONDIMENTS', price: 34.5, stock: 14 },
  { id: 'CD-0031', name: 'Samp & Beans Pack', category: 'STAPLES', price: 58.0, stock: 68 }
];

const categories = ['PROTEINS', 'FROZEN', 'CONDIMENTS', 'STAPLES'];

function decodeToken(token) {
  try {
    const payload = typeof window !== 'undefined' ? window.atob(token) : Buffer.from(token, 'base64').toString('utf-8');
    return JSON.parse(payload);
  } catch {
    return null;
  }
}

export default function StaffDashboard() {
  const router = useRouter();
  const [inventory, setInventory] = useState(defaultInventory);
  const [searchTerm, setSearchTerm] = useState('');
  const [modalOpen, setModalOpen] = useState(false);
  const [newItem, setNewItem] = useState({ name: '', category: categories[0], price: '', stock: 1 });
  const [alert, setAlert] = useState('SUPPLY RUN SCHEDULED • ETA 3h 20m');

  useEffect(() => {
    const token = window.localStorage.getItem('chowdownToken');
    const payload = token ? decodeToken(token) : null;
    if (!payload || payload.role !== 'admin') {
      router.push('/staff-login');
      return;
    }

    fetch('/api/inventory')
      .then((res) => res.ok ? res.json() : Promise.reject())
      .then((data) => setInventory(data.items))
      .catch(() => {
        setInventory(defaultInventory);
      });
  }, [router]);

  const filteredInventory = useMemo(() => inventory.filter((item) => item.name.toLowerCase().includes(searchTerm.toLowerCase()) || item.category.toLowerCase().includes(searchTerm.toLowerCase()) || item.id.toLowerCase().includes(searchTerm.toLowerCase())), [inventory, searchTerm]);

  const totalValue = useMemo(() => inventory.reduce((sum, item) => sum + item.price * item.stock, 0), [inventory]);
  const lowStockCount = useMemo(() => inventory.filter((item) => item.stock <= 20).length, [inventory]);
  const warehouseCapacity = useMemo(() => Math.min(100, Math.round((inventory.reduce((sum, item) => sum + item.stock, 0) / 150) * 100)), [inventory]);

  const openModal = () => setModalOpen(true);
  const closeModal = () => setModalOpen(false);

  const handleNewChange = (field) => (event) => {
    const value = field === 'stock' || field === 'price' ? event.target.value : event.target.value;
    setNewItem((prev) => ({ ...prev, [field]: value }));
  };

  const incrementStock = () => setNewItem((prev) => ({ ...prev, stock: Math.max(1, prev.stock + 1) }));
  const decrementStock = () => setNewItem((prev) => ({ ...prev, stock: Math.max(1, prev.stock - 1) }));

  const addToInventory = async (event) => {
    event.preventDefault();
    const item = {
      id: `CD-${Math.floor(1000 + Math.random() * 9000)}`,
      name: newItem.name,
      category: newItem.category,
      price: parseFloat(newItem.price) || 0,
      stock: Number(newItem.stock)
    };

    setInventory((current) => [item, ...current]);
    setNewItem({ name: '', category: categories[0], price: '', stock: 1 });
    setModalOpen(false);

    await fetch('/api/inventory', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(item)
    }).catch(() => null);
  };

  return (
    <main className="min-h-screen bg-surface px-6 py-10 text-white sm:px-10 lg:px-14">
      <div className="mx-auto max-w-7xl">
        <div className="flex flex-col gap-6 border-b border-white/10 pb-6 md:flex-row md:items-end md:justify-between">
          <div>
            <span className="text-xs uppercase tracking-[0.35em] text-accent">Inventory Ledger</span>
            <h1 className="mt-3 text-4xl font-black uppercase tracking-[-0.04em] text-white">CHOW DOWN stock cockpit</h1>
            <p className="mt-4 max-w-2xl text-white/70">Live inventory tracking, low-stock alerts, and supply monitoring for admin teams.</p>
          </div>
          <div className="flex flex-wrap items-center gap-3">
            <button onClick={openModal} className="rounded-full bg-accent px-5 py-3 text-sm font-semibold uppercase tracking-[0.15em] text-surface transition hover:bg-[#95d83a]">+ NEW ITEM</button>
            <button className="rounded-full border border-white/10 bg-black/40 px-5 py-3 text-sm uppercase tracking-[0.15em] text-white/80 transition hover:border-accent">EXPORT CSV</button>
          </div>
        </div>

        <div className="mt-8 grid gap-5 lg:grid-cols-3">
          <div className="rounded-[32px] border border-white/10 bg-panel p-6 shadow-panel">
            <span className="text-xs uppercase tracking-[0.35em] text-accent">TOTAL VALUE</span>
            <p className="mt-5 text-4xl font-black text-white">R {totalValue.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</p>
          </div>
          <div className="rounded-[32px] border border-white/10 bg-panel p-6 shadow-panel">
            <span className="text-xs uppercase tracking-[0.35em] text-accent">LOW STOCK ITEMS</span>
            <p className="mt-5 text-4xl font-black text-accent3">{lowStockCount}</p>
          </div>
          <div className="rounded-[32px] border border-white/10 bg-panel p-6 shadow-panel">
            <span className="text-xs uppercase tracking-[0.35em] text-accent">WAREHOUSE CAPACITY</span>
            <div className="mt-5 flex items-center gap-4">
              <div className="h-14 w-14 rounded-full border border-white/10 bg-black/30 grid place-items-center text-xl font-black text-accent">{warehouseCapacity}%</div>
              <div>
                <p className="text-sm text-white/70">Stock level</p>
                <p className="mt-1 text-white/90">{warehouseCapacity} percent filled</p>
              </div>
            </div>
          </div>
        </div>

        <div className="mt-8 rounded-[36px] border border-white/10 bg-panel p-6 shadow-panel">
          <div className="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
            <input
              type="search"
              value={searchTerm}
              onChange={(event) => setSearchTerm(event.target.value)}
              placeholder="SEARCH INVENTORY..."
              className="w-full rounded-full border border-white/10 bg-black/30 px-5 py-4 text-sm text-white outline-none placeholder:text-white/40 md:max-w-md"
            />
            <div className="flex flex-wrap gap-3 text-sm text-white/70">
              <span className="rounded-full border border-white/10 bg-white/5 px-4 py-2 uppercase tracking-[0.2em]">{filteredInventory.length} results</span>
              <span className="rounded-full border border-white/10 bg-white/5 px-4 py-2 uppercase tracking-[0.2em]">Filtered</span>
            </div>
          </div>

          <div className="mt-6 overflow-x-auto">
            <table className="min-w-full text-left text-sm text-white/70">
              <thead>
                <tr className="border-b border-white/10 text-white/60">
                  <th className="px-4 py-4">ID</th>
                  <th className="px-4 py-4">Item Name</th>
                  <th className="px-4 py-4">Category</th>
                  <th className="px-4 py-4">Price (Unit)</th>
                  <th className="px-4 py-4">Stock Count</th>
                  <th className="px-4 py-4">Actions</th>
                </tr>
              </thead>
              <tbody>
                {filteredInventory.map((item) => (
                  <tr key={item.id} className="border-t border-white/10 transition hover:bg-white/5">
                    <td className="px-4 py-5 text-white">#{item.id}</td>
                    <td className="px-4 py-5 font-semibold text-white">{item.name}</td>
                    <td className="px-4 py-5">
                      <span className={`inline-flex rounded-full px-3 py-1 text-[11px] uppercase tracking-[0.32em] ${item.category === 'PROTEINS' ? 'bg-accent/10 text-accent' : item.category === 'FROZEN' ? 'bg-accent3/10 text-accent3' : item.category === 'CONDIMENTS' ? 'bg-peach/15 text-peach' : 'bg-white/10 text-white/80'}`}>
                        {item.category}
                      </span>
                    </td>
                    <td className="px-4 py-5">R {item.price.toFixed(2)}</td>
                    <td className={`px-4 py-5 text-sm font-semibold ${item.stock <= 20 ? 'text-accent3' : 'text-accent'}`}>{item.stock}</td>
                    <td className="px-4 py-5">
                      <button className="rounded-full border border-white/10 bg-white/5 px-3 py-2 text-xs uppercase tracking-[0.2em] text-white/70 transition hover:border-accent hover:text-accent">Edit</button>
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
        </div>

        <div className="mt-8 grid gap-6 lg:grid-cols-3">
          <div className="rounded-[32px] border border-white/10 bg-panel p-6 shadow-panel">
            <span className="text-xs uppercase tracking-[0.35em] text-accent">Live Kitchen Feed</span>
            <p className="mt-4 text-white/70">Peak hour prep trending at 82% volume. Latest batch prepping: Chicken strips and samosas.</p>
          </div>
          <div className="rounded-[32px] border border-white/10 bg-[#2A2A2A] p-6 shadow-panel">
            <span className="text-xs uppercase tracking-[0.35em] text-accent">SUPPLY RUN ALERT</span>
            <p className="mt-4 text-xl font-black text-white">{alert}</p>
          </div>
          <div className="rounded-[32px] border border-white/10 bg-panel p-6 shadow-panel">
            <span className="text-xs uppercase tracking-[0.35em] text-accent">Warehouse status</span>
            <div className="mt-6 flex items-center gap-4">
              <div className="h-28 w-28 rounded-full border border-accent/30 bg-black/30 grid place-items-center text-3xl font-black text-accent">{warehouseCapacity}%</div>
              <div>
                <p className="text-sm text-white/70">Overall capacity utilization</p>
                <p className="mt-2 text-white/90">Status is stable, re-stock plan active.</p>
              </div>
            </div>
          </div>
        </div>
      </div>

      {modalOpen && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-black/60 p-6">
          <div className="w-full max-w-2xl rounded-[36px] border border-white/10 bg-surface p-8 shadow-panel">
            <div className="flex items-center justify-between gap-4">
              <div>
                <span className="text-xs uppercase tracking-[0.35em] text-accent">Stock Entry</span>
                <h2 className="mt-3 text-3xl font-black uppercase text-white">Add a new batch to inventory</h2>
              </div>
              <button onClick={closeModal} className="rounded-full border border-white/10 bg-black/40 px-4 py-3 text-sm text-white/70 transition hover:border-accent hover:text-accent">Close</button>
            </div>
            <form className="mt-8 space-y-6" onSubmit={addToInventory}>
              <div className="grid gap-6 lg:grid-cols-2">
                <label className="block text-sm text-white/80">
                  <span className="mb-2 block uppercase tracking-[0.2em] text-white/60">Product Name</span>
                  <input type="text" value={newItem.name} onChange={handleNewChange('name')} required className="w-full rounded-3xl border border-white/10 bg-black/30 px-5 py-4 text-white outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/20" />
                </label>
                <label className="block text-sm text-white/80">
                  <span className="mb-2 block uppercase tracking-[0.2em] text-white/60">Category</span>
                  <select value={newItem.category} onChange={handleNewChange('category')} className="w-full rounded-3xl border border-white/10 bg-black/30 px-5 py-4 text-white outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/20">
                    {categories.map((category) => <option key={category} value={category}>{category}</option>)}
                  </select>
                </label>
              </div>
              <div className="grid gap-6 lg:grid-cols-2">
                <label className="block text-sm text-white/80">
                  <span className="mb-2 block uppercase tracking-[0.2em] text-white/60">Unit Price (R)</span>
                  <div className="relative">
                    <span className="pointer-events-none absolute inset-y-0 left-5 flex items-center text-white/60">R</span>
                    <input type="number" min="0" step="0.01" value={newItem.price} onChange={handleNewChange('price')} required className="w-full rounded-3xl border border-white/10 bg-black/30 px-5 py-4 pl-11 text-white outline-none transition focus:border-accent focus:ring-2 focus:ring-accent/20" />
                  </div>
                </label>
                <label className="block text-sm text-white/80">
                  <span className="mb-2 block uppercase tracking-[0.2em] text-white/60">Initial Stock Count</span>
                  <div className="flex items-center gap-3 rounded-3xl border border-white/10 bg-black/30 px-3 py-2">
                    <button type="button" onClick={decrementStock} className="rounded-full bg-white/5 px-4 py-2 text-white/80 transition hover:bg-white/10">-</button>
                    <input type="number" min="1" value={newItem.stock} onChange={handleNewChange('stock')} className="w-full bg-transparent text-center text-white outline-none" />
                    <button type="button" onClick={incrementStock} className="rounded-full bg-white/5 px-4 py-2 text-white/80 transition hover:bg-white/10">+</button>
                  </div>
                </label>
              </div>
              <div className="flex flex-wrap gap-4 pt-4">
                <button type="button" onClick={closeModal} className="rounded-full border border-white/10 bg-black/30 px-6 py-3 text-sm uppercase tracking-[0.15em] text-white/80 transition hover:border-accent">CANCEL</button>
                <button type="submit" className="rounded-full bg-accent3 px-6 py-3 text-sm uppercase tracking-[0.15em] text-white transition hover:bg-[#d13a3a]">ADD TO INVENTORY</button>
              </div>
            </form>
          </div>
        </div>
      )}
    </main>
  );
}
