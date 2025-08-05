import { createClient } from '@supabase/supabase-js'

const supabaseUrl = process.env.SUPABASE_URL
const supabaseKey = process.env.SUPABASE_SERVICE_ROLE_KEY || process.env.SUPABASE_ANON_KEY
const supabase = createClient(supabaseUrl, supabaseKey)

export default async function handler(req, res) {
  if (req.method !== 'POST') {
    return res.status(405).json({ message: 'Method not allowed' })
  }

  try {
    const { username, password } = req.body

    // Admin credentials (in production, use environment variables)
    const ADMIN_USERNAME = process.env.ADMIN_USERNAME || 'admin123'
    const ADMIN_PASSWORD = process.env.ADMIN_PASSWORD || '12Admin@3'

    if (username === ADMIN_USERNAME && password === ADMIN_PASSWORD) {
      // Create a simple session token (in production, use JWT)
      const sessionToken = Buffer.from(`${username}:${Date.now()}`).toString('base64')
      
      return res.status(200).json({ 
        success: true, 
        message: 'Login successful',
        token: sessionToken,
        user: { username }
      })
    } else {
      return res.status(401).json({ 
        success: false, 
        message: 'Invalid username or password' 
      })
    }

  } catch (error) {
    console.error('Server error:', error)
    return res.status(500).json({ 
      success: false, 
      message: 'Internal server error' 
    })
  }
} 