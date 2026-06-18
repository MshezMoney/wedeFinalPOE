import { MongoClient } from 'mongodb';

const uri = process.env.MONGODB_URI;
const options = {};
let cachedClient = null;
let cachedDb = null;

export async function connectToDatabase() {
  if (!uri) {
    return null;
  }

  if (cachedDb) {
    return { client: cachedClient, db: cachedDb };
  }

  const client = new MongoClient(uri, options);
  await client.connect();
  const db = client.db(process.env.MONGODB_DB || 'chowdown');
  cachedClient = client;
  cachedDb = db;
  return { client, db };
}
