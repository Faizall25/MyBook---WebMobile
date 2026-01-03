package com.example.my_book.data.model

data class AuthResponse(
    val message: String?,
    val token: String?,
    val user: User?
)
