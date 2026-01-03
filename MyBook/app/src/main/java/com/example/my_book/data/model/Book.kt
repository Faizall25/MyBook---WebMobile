package com.example.my_book.data.model

data class Book(
    val id: Int,
    val title: String,
    val author: String,
    val description: String?,
    val stock: Int,
    val image: String?,
    val created_at: String? = null,
    val updated_at: String? = null
)
