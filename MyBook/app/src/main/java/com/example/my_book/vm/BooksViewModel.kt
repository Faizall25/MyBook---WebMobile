package com.example.my_book.vm

import androidx.lifecycle.MutableLiveData
import androidx.lifecycle.ViewModel
import androidx.lifecycle.viewModelScope
import com.example.my_book.data.model.Book
import com.example.my_book.data.repository.BookRepository
import kotlinx.coroutines.launch
import java.io.File

class BooksViewModel(private val repo: BookRepository) : ViewModel() {
    val list = MutableLiveData<List<Book>>()
    val loading = MutableLiveData<Boolean>()
    val error = MutableLiveData<String?>()

    suspend fun getBook(id: Int) = repo.getBook(id)

    fun loadBooks() = viewModelScope.launch {
        loading.value = true
        val r = repo.getBooks()

        if (r.isSuccess) {
            list.value = r.getOrNull() ?: emptyList()
        } else {
            error.value = r.exceptionOrNull()?.message
        }

        loading.value = false
    }

    fun createBook(title: String, author: String, description: String?, stock: Int, image: File?, onResult: (Boolean, String?) -> Unit) =
        viewModelScope.launch {
            loading.value = true
            val r = repo.createBook(title, author, description, stock, image)

            if (r.isSuccess) onResult(true, null)
            else onResult(false, r.exceptionOrNull()?.message)

            loading.value = false
        }

    fun updateBook(id: Int, title: String, author: String, description: String?, stock: Int, image: File?, onResult: (Boolean, String?) -> Unit) =
        viewModelScope.launch {
            loading.value = true
            val r = repo.updateBook(id, title, author, description, stock, image)

            if (r.isSuccess) onResult(true, null)
            else onResult(false, r.exceptionOrNull()?.message)

            loading.value = false
        }

    fun deleteBook(id: Int, onResult: (Boolean, String?) -> Unit) = viewModelScope.launch {
        loading.value = true
        val r = repo.deleteBook(id)

        if (r.isSuccess) onResult(true, null)
        else onResult(false, r.exceptionOrNull()?.message)

        loading.value = false
    }
}
