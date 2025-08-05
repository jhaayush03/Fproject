import { createClient } from '@supabase/supabase-js'

const supabaseUrl = process.env.SUPABASE_URL
const supabaseKey = process.env.SUPABASE_ANON_KEY
const supabase = createClient(supabaseUrl, supabaseKey)

export default async function handler(req, res) {
  if (req.method !== 'POST') {
    return res.status(405).json({ message: 'Method not allowed' })
  }

  try {
    const { student_name, student_email, student_phone, parents_phone, address, class: studentClass } = req.body

    // Validation
    if (!student_name || !student_email || !student_phone || !parents_phone || !address || !studentClass) {
      return res.status(400).json({ 
        success: false, 
        message: 'All fields are required' 
      })
    }

    // Email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/
    if (!emailRegex.test(student_email)) {
      return res.status(400).json({ 
        success: false, 
        message: 'Please enter a valid email address' 
      })
    }

    // Insert into Supabase
    const { data, error } = await supabase
      .from('contact_submissions')
      .insert([
        {
          student_name,
          student_email,
          student_phone,
          parents_phone,
          address,
          class: studentClass,
          submission_date: new Date().toISOString()
        }
      ])
      .select()

    if (error) {
      console.error('Supabase error:', error)
      return res.status(500).json({ 
        success: false, 
        message: 'Error saving submission. Please try again.' 
      })
    }

    // Send email notification (optional)
    // You can integrate with services like SendGrid, Mailgun, etc.
    
    return res.status(200).json({ 
      success: true, 
      message: 'Form submitted successfully!',
      data: data[0]
    })

  } catch (error) {
    console.error('Server error:', error)
    return res.status(500).json({ 
      success: false, 
      message: 'Internal server error. Please try again.' 
    })
  }
} 