package com.example.my_book.data.repository

import android.content.Context
import com.example.my_book.data.api.ApiService
import com.example.my_book.data.model.Book
import com.example.my_book.util.MultipartHelper.filePart
import com.example.my_book.util.MultipartHelper.stringPart
import com.example.my_book.util.SecurePrefs
import kotlinx.coroutines.Dispatchers
import kotlinx.coroutines.withContext
import okhttp3.MultipartBody
import java.io.File

class BookRepository(
    private val api: ApiService,
    private val ctx: Context
) {

    private fun authHeader(): String? =
        SecurePrefs.getToken(ctx)?.let { "Bearer $it" }

    suspend fun getBooks(): Result<List<Book>> = withContext(Dispatchers.IO) {
        try {
            val res = api.getBooks(auth = authHeader())
            val body = res.body()

            if (res.isSuccessful && body?.data != null) {
                Result.success(body.data)
            } else {
                Result.failure(Exception(body?.message ?: "Load books failed"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun getBook(id: Int): Result<Book> = withContext(Dispatchers.IO) {
        try {
            val res = api.getBook(id = id, auth = authHeader())
            val body = res.body()

            if (res.isSuccessful && body != null) {
                Result.success(body.book)
            } else {
                Result.failure(Exception("Book not found"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }


    suspend fun createBook(
        title: String,
        author: String,
        description: String?,
        stock: Int,
        imageFile: File?
    ): Result<Book> = withContext(Dispatchers.IO) {
        try {
            val imagePart = imageFile?.let { filePart("image", it) }

            val res = api.createBook(
                title = stringPart(title),
                author = stringPart(author),
                description = description?.let { stringPart(it) },
                stock = stringPart(stock.toString()),
                image = imagePart,
                auth = authHeader()
            )

            val body = res.body()
            if (res.isSuccessful && body?.data != null) {
                Result.success(body.data)
            } else {
                Result.failure(Exception(body?.message ?: "Create failed"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun updateBook(
        id: Int,
        title: String,
        author: String,
        description: String?,
        stock: Int,
        imageFile: File?
    ): Result<Book> = withContext(Dispatchers.IO) {
        try {
            val imagePart = imageFile?.let { filePart("image", it) }

            val res = api.updateBook(
                id = id,
                title = stringPart(title),
                author = stringPart(author),
                description = description?.let { stringPart(it) },
                stock = stringPart(stock.toString()),
                image = imagePart,
                auth = authHeader()
            )

            val body = res.body()
            if (res.isSuccessful && body?.data != null) {
                Result.success(body.data)
            } else {
                Result.failure(Exception(body?.message ?: "Update failed"))
            }
        } catch (e: Exception) {
            Result.failure(e)
        }
    }

    suspend fun deleteBook(id: Int): Result<Unit> = withContext(Dispatchers.IO) {
        try {
            val res = api.deleteBook(id = id, auth = authHeader())
            val body = res.body()

            if (res.isSuccessful) Result.success(Unit)
            else Result.failure(Exception(body?.message ?: "Delete failed"))
        } catch (e: Exception) {
            Result.failure(e)
        }
    }
}

