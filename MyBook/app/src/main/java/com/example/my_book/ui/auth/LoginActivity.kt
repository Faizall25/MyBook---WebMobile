package com.example.my_book.ui.auth

import android.content.Intent
import android.os.Bundle
import android.widget.Button
import android.widget.EditText
import android.widget.TextView
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import com.example.my_book.R
import com.example.my_book.data.api.Network
import com.example.my_book.data.repository.AuthRepository
import com.example.my_book.ui.books.BooksActivity
import com.example.my_book.vm.AuthViewModel

class LoginActivity : AppCompatActivity() {

    private lateinit var vm: AuthViewModel
    private var hasNavigated = false   // ⬅️ KUNCI

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_login)

        val etEmail = findViewById<EditText>(R.id.etEmail)
        val etPassword = findViewById<EditText>(R.id.etPassword)
        val btnLogin = findViewById<Button>(R.id.btnLogin)
        val tvRegister = findViewById<TextView>(R.id.tvToRegister)

        vm = AuthViewModel(AuthRepository(Network.api, this))

        // 🔑 OBSERVE SEKALI
        vm.user.observe(this) { auth ->
            if (auth != null && !hasNavigated) {
                hasNavigated = true
                Toast.makeText(this, "NAVIGATE TO BOOKS", Toast.LENGTH_SHORT).show()
                startActivity(
                    Intent(this, BooksActivity::class.java).apply {
                        flags = Intent.FLAG_ACTIVITY_NEW_TASK or Intent.FLAG_ACTIVITY_CLEAR_TASK
                    }
                )
                finish()
            }
        }

        vm.error.observe(this) { msg ->
            msg?.let {
                Toast.makeText(this, it, Toast.LENGTH_SHORT).show()
            }
        }

        btnLogin.setOnClickListener {
            val email = etEmail.text.toString().trim()
            val pass = etPassword.text.toString()

            if (email.isEmpty() || pass.isEmpty()) {
                Toast.makeText(this, "Email & password required", Toast.LENGTH_SHORT).show()
                return@setOnClickListener
            }

            vm.login(email, pass)
        }

        tvRegister.setOnClickListener {
            startActivity(Intent(this, RegisterActivity::class.java))
        }
    }
}



