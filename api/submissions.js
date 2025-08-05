import { createClient } from '@supabase/supabase-js'

const supabaseUrl = process.env.SUPABASE_URL
const supabaseKey = process.env.SUPABASE_SERVICE_ROLE_KEY || process.env.SUPABASE_ANON_KEY
const supabase = createClient(supabaseUrl, supabaseKey)

export default async function handler(req, res) {
  if (req.method !== 'GET') {
    return res.status(405).json({ message: 'Method not allowed' })
  }

  try {
    // Get all submissions ordered by submission date
    const { data, error } = await supabase
      .from('contact_submissions')
      .select('*')
      .order('submission_date', { ascending: false })

    if (error) {
      console.error('Supabase error:', error)
      return res.status(500).json({ 
        success: false, 
        message: 'Error fetching submissions' 
      })
    }

    return res.status(200).json({ 
      success: true, 
      submissions: data || []
    })

  } catch (error) {
    console.error('Server error:', error)
    return res.status(500).json({ 
      success: false, 
      message: 'Internal server error' 
    })
  }
} 