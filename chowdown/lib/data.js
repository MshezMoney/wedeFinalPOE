import { connectToDatabase } from './mongo';

const staffAccounts = [
  { staffId: 'CHOW_STAFF_ID', password: 'streetheat123', name: 'Admin Operator' }
];

const fallbackUsers = [
  { name: 'Zinhle', email: 'zinhle@chowdown.co.za', whatsapp: '+27821234567', password: 'streetfood' }
];

const fallbackInventory = [
  { id: 'CD-0012', name: 'Boerewors Rolls (Bulk)', category: 'PROTEINS', price: 122.5, stock: 46 },
  { id: 'CD-0018', name: 'Pre-Pack Frozen Wingz', category: 'FROZEN', price: 89.0, stock: 22 },
  { id: 'CD-0024', name: 'Rooibos Infusion', category: 'CONDIMENTS', price: 34.5, stock: 14 },
  { id: 'CD-0031', name: 'Samp & Beans Pack', category: 'STAPLES', price: 58.0, stock: 68 }
];

function generateToken(payload) {
  const token = Buffer.from(JSON.stringify(payload)).toString('base64');
  return token;
}

async function getCollection(name) {
  const connection = await connectToDatabase();
  if (!connection) {
    return null;
  }
  return connection.db.collection(name);
}

export async function findUserByEmail(email) {
  const collection = await getCollection('users');
  if (collection) {
    return collection.findOne({ email });
  }
  return fallbackUsers.find((user) => user.email.toLowerCase() === email.toLowerCase()) || null;
}

export async function createCustomer({ name, email, whatsapp, password }) {
  const existing = await findUserByEmail(email);
  if (existing) {
    throw new Error('Email already registered');
  }

  const user = { name, email, whatsapp, password, role: 'customer' };
  const collection = await getCollection('users');
  if (collection) {
    await collection.insertOne(user);
  } else {
    fallbackUsers.push(user);
  }

  return { token: generateToken({ email, role: 'customer', name }), role: 'customer' };
}

export async function authenticateCustomer(email, password) {
  const user = await findUserByEmail(email);
  if (!user || user.password !== password) {
    return null;
  }
  return { token: generateToken({ email, role: 'customer', name: user.name }), role: 'customer', name: user.name };
}

export async function authenticateStaff(staffId, password) {
  const staffRecord = staffAccounts.find((record) => record.staffId === staffId && record.password === password);
  if (!staffRecord) {
    return null;
  }
  return { token: generateToken({ staffId, role: 'admin', name: staffRecord.name }), role: 'admin', name: staffRecord.name };
}

export async function getInventory(search = '') {
  const collection = await getCollection('inventory');
  if (collection) {
    const query = search ? { $text: { $search: search } } : {};
    return collection.find(query).toArray();
  }
  if (!search) {
    return fallbackInventory;
  }
  const normalizedSearch = search.toLowerCase();
  return fallbackInventory.filter((item) => item.name.toLowerCase().includes(normalizedSearch) || item.category.toLowerCase().includes(normalizedSearch) || item.id.toLowerCase().includes(normalizedSearch));
}

export async function addInventoryItem(item) {
  const collection = await getCollection('inventory');
  if (collection) {
    await collection.insertOne(item);
  } else {
    fallbackInventory.unshift(item);
  }
  return item;
}

export async function exportInventoryCsv() {
  const items = await getInventory();
  const header = 'ID,Name,Category,Price,Stock';
  const rows = items.map((item) => `${item.id},"${item.name}",${item.category},${item.price},${item.stock}`);
  return `${header}\n${rows.join('\n')}`;
}
