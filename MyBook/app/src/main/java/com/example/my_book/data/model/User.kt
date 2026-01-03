package com.example.my_book.data.model

data class User(
    val id: Int,
    val name: String,
    val username: String,
    val email: String,
    val phone: String? = null,
    val address: String? = null,
    val gender: String? = null,
    val university: String? = null
)
