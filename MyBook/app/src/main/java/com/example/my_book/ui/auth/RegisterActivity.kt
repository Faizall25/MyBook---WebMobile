package com.example.my_book.ui.auth

import android.content.Intent
import android.os.Bundle
import android.widget.Button
import android.widget.EditText
import android.widget.Toast
import androidx.appcompat.app.AppCompatActivity
import com.example.my_book.R
import com.example.my_book.data.api.Network
import com.example.my_book.data.repository.AuthRepository
import com.example.my_book.vm.AuthViewModel
import com.example.my_book.ui.books.BooksActivity

class RegisterActivity : AppCompatActivity() {

    private lateinit var vm: AuthViewModel

    override fun onCreate(savedInstanceState: Bundle?) {
        super.onCreate(savedInstanceState)
        setContentView(R.layout.activity_register)

        vm = AuthViewModel(AuthRepository(Network.api, this))

        vm.user.observe(this) {
            if (it != null) {
                Toast.makeText(this, "Register berhasil, silakan login", Toast.LENGTH_SHORT).show()

                startActivity(
                    Intent(this, LoginActivity::class.java).apply {
                        flags = Intent.FLAG_ACTIVITY_CLEAR_TOP or Intent.FLAG_ACTIVITY_NEW_TASK
                    }
                )
                finish()
            }
        }


        vm.error.observe(this) {
            it?.let { Toast.makeText(this, it, Toast.LENGTH_SHORT).show() }
        }

        findViewById<Button>(R.id.btnRegister).setOnClickListener {
            val map = mapOf(
                "name" to findViewById<EditText>(R.id.etName).text.toString(),
                "username" to findViewById<EditText>(R.id.etUsername).text.toString(),
                "email" to findViewById<EditText>(R.id.etEmail).text.toString(),
                "password" to findViewById<EditText>(R.id.etPassword).text.toString(),
                "phone" to findViewById<EditText>(R.id.etPhone).text.toString(),
                "address" to findViewById<EditText>(R.id.etAddress).text.toString(),
                "university" to findViewById<EditText>(R.id.etUniversity).text.toString(),
                "gender" to "L" // 🔑 WAJIB
            )

            vm.register(map)
        }
    }
}

