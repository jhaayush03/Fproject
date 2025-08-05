import { createClient } from '@supabase/supabase-js'

const supabaseUrl = process.env.SUPABASE_URL
const supabaseKey = process.env.SUPABASE_SERVICE_ROLE_KEY || process.env.SUPABASE_ANON_KEY
const supabase = createClient(supabaseUrl, supabaseKey)

export default async function handler(req, res) {
  if (req.method !== 'DELETE') {
    return res.status(405).json({ message: 'Method not allowed' })
  }

  try {
    const { id } = req.query

    if (!id) {
      return res.status(400).json({ 
        success: false, 
        message: 'Submission ID is required' 
      })
    }

    // Delete the submission
    const { error } = await supabase
      .from('contact_submissions')
      .delete()
      .eq('id', id)

    if (error) {
      console.error('Supabase error:', error)
      return res.status(500).json({ 
        success: false, 
        message: 'Error deleting submission' 
      })
    }

    return res.status(200).json({ 
      success: true, 
      message: 'Submission deleted successfully' 
    })

  } catch (error) {
    console.error('Server error:', error)
    return res.status(500).json({ 
      success: false, 
      message: 'Internal server error' 
    })
  }
} 