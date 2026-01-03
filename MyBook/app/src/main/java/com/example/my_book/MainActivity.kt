package com.example.my_book

import android.content.Intent
import android.os.Bundle
import androidx.appcompat.app.AppCompatActivity
import com.example.my_book.ui.books.BooksActivity
import com.example.my_book.ui.landing.LandingActivity
import com.example.my_book.util.SecurePrefs

class MainActivity : AppCompatActivity() {

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)

        if (!isTaskRoot) {
            finish()
            return
        }

        val token = SecurePrefs.getToken(this)

        val intent = if (token.isNullOrEmpty()) {
            Intent(this, LandingActivity::class.java)
        } else {
            Intent(this, BooksActivity::class.java)
        }

        intent.flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK
        startActivity(intent)
        finish()
    }
}
